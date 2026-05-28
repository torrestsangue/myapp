<?php

namespace App\Controllers\Api;

use App\Libraries\JwtService;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseApiController
{
    public function register()
    {
        $data = $this->getJsonInput();

        $rules = [
            'nom' => 'required|min_length[2]',
            'prenom' => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[utilisateur.email]',
            'password' => 'required|min_length[8]',
            'role' => 'required|in_list[conducteur,passager,les deux]',
            'telephone' => 'permit_empty|min_length[8]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $userModel = new UtilisateurModel();
        $userId = $userModel->insert([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'telephone' => $data['telephone'] ?? null,
            'is_admin' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ], true);

        return $this->issueToken((int) $userId);
    }

    public function login()
    {
        $data = $this->getJsonInput();
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidation($this->validator->getErrors());
        }

        $user = (new UtilisateurModel())->where('email', $data['email'])->first();
        if ($user === null || ! isset($user['password_hash']) || ! password_verify($data['password'], $user['password_hash'])) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Email ou mot de passe invalide.',
            ]);
        }

        return $this->issueToken((int) $user['id_user']);
    }

    public function me()
    {
        $user = $this->currentUser();
        unset($user['password_hash']);

        return $this->ok($user ?? []);
    }

    public function logout()
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Déconnexion réussie.',
        ]);
    }

    private function issueToken(int $userId)
    {
        $user = (new UtilisateurModel())->find($userId);
        unset($user['password_hash']);
        $ttl = 60 * 60 * 24 * 7;
        $tokenValue = (new JwtService())->generate([
            'uid' => $userId,
            'role' => $user['role'] ?? 'passager',
            'is_admin' => (int) ($user['is_admin'] ?? 0),
        ], $ttl);
        $expiresAt = date('Y-m-d H:i:s', time() + $ttl);

        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)->setJSON([
            'success' => true,
            'data' => [
                'token' => $tokenValue,
                'expires_at' => $expiresAt,
                'user' => $user,
            ],
        ]);
    }
}
