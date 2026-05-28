<?php

namespace App\Controllers\Api;

use App\Models\PieceVehiculeModel;
use CodeIgniter\HTTP\ResponseInterface;

class UploadsController extends BaseApiController
{
    public function uploadDocument()
    {
        $user = $this->currentUser();
        if ($user === null) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Non autorisé.',
            ]);
        }

        $rules = [
            'file' => 'uploaded[file]|max_size[file,5120]|is_image[file]',
            'type_piece' => 'required|in_list[profil,piece_identite,assurance,carte_grise,visite_technique]',
        ];

        if (! $this->validate($rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        $newName = $file->getRandomName();
        $relativeDir = 'uploads/pieces';
        $file->move(WRITEPATH . $relativeDir, $newName);

        $record = [
            'id_user' => (int) $user['id_user'],
            'id_vehicule' => $this->request->getPost('id_vehicule') !== null ? (int) $this->request->getPost('id_vehicule') : null,
            'type_piece' => $this->request->getPost('type_piece'),
            'fichier_path' => $relativeDir . '/' . $newName,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $model = new PieceVehiculeModel();
        $id = $model->insert($record, true);

        return $this->ok($model->find($id), ResponseInterface::HTTP_CREATED);
    }
}
