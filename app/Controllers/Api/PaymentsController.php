<?php

namespace App\Controllers\Api;

use App\Models\ReservationModel;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentsController extends BaseApiController
{
    public function pay()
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
            'id_reservation' => 'required|is_natural_no_zero',
            'methode' => 'required|in_list[mobile_money,orange_money,mtn_mobile_money,especes]',
            'numero' => 'permit_empty|min_length[8]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $reservation = (new ReservationModel())->find((int) $data['id_reservation']);
        if ($reservation === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Réservation introuvable.',
            ]);
        }

        $result = $this->callProvider($data);

        return $this->ok($result);
    }

    private function callProvider(array $data): array
    {
        if ($data['methode'] === 'orange_money') {
            return $this->callOrangeMoney($data);
        }

        if ($data['methode'] === 'mtn_mobile_money') {
            return $this->callMtnMoney($data);
        }

        return [
            'provider' => $data['methode'],
            'status' => 'simule',
            'message' => 'Paiement local simulé.',
        ];
    }

    private function callOrangeMoney(array $data): array
    {
        $url = env('payments.orange.url', '');
        $apiKey = env('payments.orange.apiKey', '');

        if ($url === '' || $apiKey === '') {
            return [
                'provider' => 'orange_money',
                'status' => 'simule',
                'message' => 'Config Orange manquante, mode simulation.',
            ];
        }

        return $this->postJson($url, ['number' => $data['numero'] ?? '', 'reference' => (int) $data['id_reservation']], $apiKey, 'orange_money');
    }

    private function callMtnMoney(array $data): array
    {
        $url = env('payments.mtn.url', '');
        $apiKey = env('payments.mtn.apiKey', '');

        if ($url === '' || $apiKey === '') {
            return [
                'provider' => 'mtn_mobile_money',
                'status' => 'simule',
                'message' => 'Config MTN manquante, mode simulation.',
            ];
        }

        return $this->postJson($url, ['number' => $data['numero'] ?? '', 'reference' => (int) $data['id_reservation']], $apiKey, 'mtn_mobile_money');
    }

    private function postJson(string $url, array $payload, string $apiKey, string $provider): array
    {
        $client = service('curlrequest');

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);

            return [
                'provider' => $provider,
                'status' => 'envoye',
                'http_code' => $response->getStatusCode(),
                'body' => json_decode($response->getBody(), true),
            ];
        } catch (\Throwable $e) {
            return [
                'provider' => $provider,
                'status' => 'erreur',
                'message' => $e->getMessage(),
            ];
        }
    }
}
