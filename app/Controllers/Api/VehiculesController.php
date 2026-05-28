<?php

namespace App\Controllers\Api;

use App\Models\VehiculeModel;
use CodeIgniter\HTTP\ResponseInterface;

class VehiculesController extends BaseApiController
{
    public function index()
    {
        $idUser = $this->request->getGet('id_user');
        $model = new VehiculeModel();

        if ($idUser !== null) {
            return $this->ok($model->where('id_user', (int) $idUser)->findAll());
        }

        return $this->ok($model->orderBy('id_vehicule', 'DESC')->findAll());
    }

    public function create()
    {
        $data = $this->getJsonInput();

        $rules = [
            'id_user' => 'required|is_natural_no_zero',
            'marque' => 'required|min_length[2]',
            'modele' => 'required|min_length[1]',
            'immatriculation' => 'required|is_unique[vehicule.immatriculation]',
            'couleur' => 'permit_empty|max_length[40]',
            'categorie' => 'permit_empty|max_length[40]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $model = new VehiculeModel();
        $id = $model->insert($data, true);

        return $this->ok($model->find($id), ResponseInterface::HTTP_CREATED);
    }

    public function update($id = null)
    {
        $model = new VehiculeModel();
        $vehicule = $model->find((int) $id);

        if ($vehicule === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Véhicule introuvable.',
            ]);
        }

        $data = $this->getJsonInput();

        $rules = [
            'id_user' => 'permit_empty|is_natural_no_zero',
            'marque' => 'permit_empty|min_length[2]',
            'modele' => 'permit_empty|min_length[1]',
            'immatriculation' => "permit_empty|is_unique[vehicule.immatriculation,id_vehicule,{$id}]",
            'couleur' => 'permit_empty|max_length[40]',
            'categorie' => 'permit_empty|max_length[40]',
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
        $model = new VehiculeModel();
        $vehicule = $model->find((int) $id);

        if ($vehicule === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Véhicule introuvable.',
            ]);
        }

        $model->delete((int) $id);

        return $this->response->setStatusCode(ResponseInterface::HTTP_OK)->setJSON([
            'success' => true,
            'message' => 'Véhicule supprimé avec succès.',
        ]);
    }
}