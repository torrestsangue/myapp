<?php

namespace App\Models;

use CodeIgniter\Model;

class PieceVehiculeModel extends Model
{
    protected $table = 'piece_vehicule';
    protected $primaryKey = 'id_piece';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'id_vehicule',
        'type_piece',
        'fichier_path',
        'created_at',
    ];
}
