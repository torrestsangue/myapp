<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthTokenModel extends Model
{
    protected $table = 'auth_token';
    protected $primaryKey = 'id_token';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'token',
        'expires_at',
        'created_at',
    ];
}
