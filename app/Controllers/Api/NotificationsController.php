<?php

namespace App\Controllers\Api;

use App\Models\NotificationLogModel;
use CodeIgniter\HTTP\ResponseInterface;

class NotificationsController extends BaseApiController
{
    public function send()
    {
        $user = $this->currentUser();
        if ($user === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Non autorisé.',
            ]);
        }

        $data = $this->getJsonInput();
        $rules = [
            'canal' => 'required|in_list[email,sms]',
            'destinataire' => 'required',
            'message' => 'required|min_length[4]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $model = new NotificationLogModel();
        $sendResult = $this->sendNotification($data['canal'], $data['destinataire'], $data['message']);
        $id = $model->insert([
            'id_user' => (int) $user['id_user'],
            'canal' => $data['canal'],
            'destinataire' => $data['destinataire'],
            'message' => $data['message'],
            'statut' => $sendResult['status'] === 'envoye' ? 'envoye' : 'simule',
            'created_at' => date('Y-m-d H:i:s'),
        ], true);

        return $this->ok([
            'log' => $model->find($id),
            'delivery' => $sendResult,
        ], ResponseInterface::HTTP_CREATED);
    }

    private function sendNotification(string $canal, string $destinataire, string $message): array
    {
        if ($canal === 'email') {
            return $this->sendEmail($destinataire, $message);
        }

        return $this->sendSms($destinataire, $message);
    }

    private function sendEmail(string $to, string $message): array
    {
        $email = service('email');
        $from = env('notifications.email.from', '');

        if ($from === '') {
            return ['status' => 'simule', 'message' => 'Expéditeur email non configuré.'];
        }

        $email->setFrom($from, 'KamerRide');
        $email->setTo($to);
        $email->setSubject('Notification KamerRide');
        $email->setMessage($message);

        if ($email->send()) {
            return ['status' => 'envoye', 'channel' => 'email'];
        }

        return ['status' => 'simule', 'message' => 'Echec envoi email, fallback simulation.'];
    }

    private function sendSms(string $to, string $message): array
    {
        $url = env('notifications.sms.url', '');
        $apiKey = env('notifications.sms.apiKey', '');
        if ($url === '' || $apiKey === '') {
            return ['status' => 'simule', 'message' => 'Config SMS manquante.'];
        }

        try {
            $response = service('curlrequest')->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'to' => $to,
                    'message' => $message,
                ],
            ]);
            return ['status' => 'envoye', 'http_code' => $response->getStatusCode()];
        } catch (\Throwable $e) {
            return ['status' => 'simule', 'message' => $e->getMessage()];
        }
    }
}
