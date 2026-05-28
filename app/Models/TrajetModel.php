<?php

namespace App\Models;

use CodeIgniter\Model;

class TrajetModel extends Model
{
    protected $table = 'trajet';
    protected $primaryKey = 'id_trajet';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'id_vehicule',
        'ville_depart',
        'ville_arrivee',
        'date_trajet',
        'nb_places',
        'prix_place',
        'description',
        'statut',
    ];
}
