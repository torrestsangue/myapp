<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'id_trajet',
        'date_demande',
        'statut_reservation',
        'nb_places_reservees',
    ];
}
