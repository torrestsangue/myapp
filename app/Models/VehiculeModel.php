<?php

namespace App\Models;

use CodeIgniter\Model;

class VehiculeModel extends Model
{
    protected $table = 'vehicule';
    protected $primaryKey = 'id_vehicule';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'marque',
        'modele',
        'immatriculation',
        'couleur',
        'categorie',
    ];
}
