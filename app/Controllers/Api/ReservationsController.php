<?php

namespace App\Controllers\Api;

use App\Models\ReservationModel;
use App\Models\TrajetModel;
use CodeIgniter\HTTP\ResponseInterface;

class ReservationsController extends BaseApiController
{
    public function index()
    {
        $idUser = $this->request->getGet('id_user');
        $model = new ReservationModel();

        if ($idUser !== null) {
            return $this->ok($model->where('id_user', (int) $idUser)->orderBy('id_reservation', 'DESC')->findAll());
        }

        return $this->ok($model->orderBy('id_reservation', 'DESC')->findAll());
    }

    public function create()
    {
        $data = $this->getJsonInput();

        $rules = [
            'id_user' => 'required|is_natural_no_zero',
            'id_trajet' => 'required|is_natural_no_zero',
            'nb_places_reservees' => 'required|is_natural_no_zero',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $trajetModel = new TrajetModel();
        $trajet = $trajetModel->find((int) $data['id_trajet']);

        if ($trajet === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Trajet introuvable.',
            ]);
        }

        $requested = (int) $data['nb_places_reservees'];
        $remaining = (int) $trajet['nb_places'];

        if ($requested > $remaining) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)->setJSON([
                'success' => false,
                'message' => 'Nombre de places insuffisant.',
            ]);
        }

        $reservationData = [
            'id_user' => (int) $data['id_user'],
            'id_trajet' => (int) $data['id_trajet'],
            'nb_places_reservees' => $requested,
            'statut_reservation' => 'confirmee',
        ];

        $reservationModel = new ReservationModel();
        $idReservation = $reservationModel->insert($reservationData, true);

        $newRemaining = $remaining - $requested;
        $trajetUpdate = ['nb_places' => $newRemaining];
        if ($newRemaining === 0) {
            $trajetUpdate['statut'] = 'complet';
        }
        $trajetModel->update((int) $data['id_trajet'], $trajetUpdate);

        return $this->ok($reservationModel->find($idReservation), ResponseInterface::HTTP_CREATED);
    }
}
