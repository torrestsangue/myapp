<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationLogModel extends Model
{
    protected $table = 'notification_log';
    protected $primaryKey = 'id_notification';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_user',
        'canal',
        'destinataire',
        'message',
        'statut',
        'created_at',
    ];
}
