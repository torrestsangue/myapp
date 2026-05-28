<?php

namespace App\Controllers\Api;

use App\Models\TrajetModel;
use CodeIgniter\HTTP\ResponseInterface;

class TrajetsController extends BaseApiController
{
    public function index()
    {
        $depart = $this->request->getGet('depart');
        $arrivee = $this->request->getGet('arrivee');
        $date = $this->request->getGet('date');

        $model = new TrajetModel();
        $builder = $model->orderBy('date_trajet', 'ASC');

        if ($depart !== null && $depart !== '') {
            $builder->like('ville_depart', $depart);
        }

        if ($arrivee !== null && $arrivee !== '') {
            $builder->like('ville_arrivee', $arrivee);
        }

        if ($date !== null && $date !== '') {
            $builder->where('DATE(date_trajet)', $date);
        }

        return $this->ok($builder->findAll());
    }

    public function create()
    {
        $data = $this->getJsonInput();

        $rules = [
            'id_user' => 'required|is_natural_no_zero',
            'id_vehicule' => 'required|is_natural_no_zero',
            'ville_depart' => 'required|min_length[2]',
            'ville_arrivee' => 'required|min_length[2]',
            'date_trajet' => 'required|valid_date[Y-m-d H:i:s]',
            'nb_places' => 'required|is_natural_no_zero',
            'prix_place' => 'required|decimal',
            'description' => 'permit_empty',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        if (! isset($data['statut'])) {
            $data['statut'] = 'actif';
        }

        $model = new TrajetModel();
        $id = $model->insert($data, true);

        return $this->ok($model->find($id), ResponseInterface::HTTP_CREATED);
    }

    public function update($id = null)
    {
        $model = new TrajetModel();
        $trajet = $model->find((int) $id);

        if ($trajet === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Trajet introuvable.',
            ]);
        }

        $data = $this->getJsonInput();

        $rules = [
            'id_user' => 'permit_empty|is_natural_no_zero',
            'id_vehicule' => 'permit_empty|is_natural_no_zero',
            'ville_depart' => 'permit_empty|min_length[2]',
            'ville_arrivee' => 'permit_empty|min_length[2]',
            'date_trajet' => 'permit_empty|valid_date[Y-m-d H:i:s]',
            'nb_places' => 'permit_empty|is_natural',
            'prix_place' => 'permit_empty|decimal',
            'description' => 'permit_empty',
            'statut' => 'permit_empty|in_list[actif,complet,annule,termine]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        if (empty($data)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)->setJSON([
                'success' => false,
                'message' => 'Aucune donnée reçue pour la modification.',
            ]);
        }

        $model->update((int) $id, $data);

        return $this->ok($model->find((int) $id));
    }

    public function delete($id = null)
    {
        $model = new TrajetModel();
        $trajet = $model->find((int) $id);

        if ($trajet === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Trajet introuvable.',
            ]);
        }

        $model->delete((int) $id);

        return $this->response->setStatusCode(ResponseInterface::HTTP_OK)->setJSON([
            'success' => true,
            'message' => 'Trajet supprimé avec succès.',
        ]);
    }
}