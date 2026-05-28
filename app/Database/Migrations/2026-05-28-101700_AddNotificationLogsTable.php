<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNotificationLogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_notification' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'canal' => [
                'type' => 'ENUM',
                'constraint' => ['email', 'sms'],
            ],
            'destinataire' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'message' => [
                'type' => 'TEXT',
            ],
            'statut' => [
                'type' => 'ENUM',
                'constraint' => ['envoye', 'simule'],
                'default' => 'simule',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
        ]);
        $this->forge->addKey('id_notification', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notification_log');
    }

    public function down()
    {
        $this->forge->dropTable('notification_log', true);
    }
}
