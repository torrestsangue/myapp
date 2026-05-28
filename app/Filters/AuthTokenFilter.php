<?php

namespace App\Filters;

use App\Libraries\JwtService;
use App\Models\UtilisateurModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request->getMethod() === 'OPTIONS') {
            return null;
        }

        $header = $request->getHeaderLine('Authorization');
        if (! str_starts_with($header, 'Bearer ')) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Token manquant.',
            ]);
        }

        $token = trim(substr($header, 7));
        $payload = (new JwtService())->verify($token);
        if ($payload === null || ! isset($payload['uid'])) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Token invalide.',
            ]);
        }

        $user = (new UtilisateurModel())->find((int) $payload['uid']);
        if ($user === null) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        service('request')->user = $user;

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
