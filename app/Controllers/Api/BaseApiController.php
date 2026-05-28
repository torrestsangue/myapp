<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BaseApiController extends BaseController
{
    protected function getJsonInput(): array
    {
        $payload = $this->request->getJSON(true);

        return is_array($payload) ? $payload : [];
    }

    protected function ok(array $data, int $code = ResponseInterface::HTTP_OK)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => true,
            'data' => $data,
        ]);
    }

    protected function failValidation(array $errors)
    {
        return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)->setJSON([
            'success' => false,
            'errors' => $errors,
        ]);
    }

    protected function currentUser(): ?array
    {
        return service('request')->user ?? null;
    }
}
