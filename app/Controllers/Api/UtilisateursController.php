<?php

namespace App\Controllers\Api;

use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\ResponseInterface;

class UtilisateursController extends BaseApiController
{
    public function index()
    {
        $users = (new UtilisateurModel())->orderBy('id_user', 'DESC')->findAll();
        $users = array_map(static function (array $u) {
            unset($u['password_hash']);
            return $u;
        }, $users);

        return $this->ok($users);
    }

    public function create()
    {
        $data = $this->getJsonInput();

        $rules = [
            'nom' => 'required|min_length[2]',
            'prenom' => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[utilisateur.email]',
            'role' => 'required|in_list[conducteur,passager,les deux]',
            'password' => 'permit_empty|min_length[8]',
            'telephone' => 'permit_empty|min_length[8]',
            'photo_profil' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $model = new UtilisateurModel();
        $payload = $data;
        if (! empty($data['password'])) {
            $payload['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        unset($payload['password']);
        $id = $model->insert($payload, true);

        $created = $model->find($id);
        unset($created['password_hash']);

        return $this->ok($created, ResponseInterface::HTTP_CREATED);
    }

    public function update($id = null)
    {
        $model = new UtilisateurModel();
        $user = $model->find((int) $id);

        if ($user === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        $data = $this->getJsonInput();

        $rules = [
            'nom' => 'permit_empty|min_length[2]',
            'prenom' => 'permit_empty|min_length[2]',
            'email' => "permit_empty|valid_email|is_unique[utilisateur.email,id_user,{$id}]",
            'role' => 'permit_empty|in_list[conducteur,passager,les deux]',
            'password' => 'permit_empty|min_length[8]',
            'telephone' => 'permit_empty|min_length[8]',
            'photo_profil' => 'permit_empty|max_length[255]',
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

        if (! empty($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        unset($data['password']);
        $model->update((int) $id, $data);

        $updated = $model->find((int) $id);
        unset($updated['password_hash']);

        return $this->ok($updated);
    }

    public function delete($id = null)
    {
        $model = new UtilisateurModel();
        $user = $model->find((int) $id);

        if ($user === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)->setJSON([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        $model->delete((int) $id);

        return $this->response->setStatusCode(ResponseInterface::HTTP_OK)->setJSON([
            'success' => true,
            'message' => 'Utilisateur supprimé avec succès.',
        ]);
    }
}