<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request->getMethod() === 'OPTIONS') {
            return null;
        }

        $user = service('request')->user ?? null;
        if ($user === null) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)->setJSON([
                'success' => false,
                'message' => 'Utilisateur non authentifié.',
            ]);
        }

        $required = $arguments ?? [];
        if ($required === []) {
            return null;
        }

        foreach ($required as $role) {
            if ($role === 'admin' && (int) ($user['is_admin'] ?? 0) === 1) {
                return null;
            }

            if (($user['role'] ?? '') === $role || (($user['role'] ?? '') === 'les deux' && ($role === 'conducteur' || $role === 'passager'))) {
                return null;
            }
        }

        return service('response')->setStatusCode(ResponseInterface::HTTP_FORBIDDEN)->setJSON([
            'success' => false,
            'message' => 'Permission insuffisante.',
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
