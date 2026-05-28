<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSecurityAndPlatformTables extends Migration
{
    public function up()
    {
        $this->forge->addColumn('utilisateur', [
            'password_hash' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'email',
            ],
            'is_admin' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'role',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'photo_profil',
            ],
        ]);

        $this->forge->addField([
            'id_token' => [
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
            'token' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true,
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
        ]);
        $this->forge->addKey('id_token', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('auth_token');

        $this->forge->addField([
            'id_piece' => [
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
            'id_vehicule' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'type_piece' => [
                'type' => 'ENUM',
                'constraint' => ['profil', 'piece_identite', 'assurance', 'carte_grise', 'visite_technique'],
            ],
            'fichier_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
        ]);
        $this->forge->addKey('id_piece', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_vehicule', 'vehicule', 'id_vehicule', 'SET NULL', 'CASCADE');
        $this->forge->createTable('piece_vehicule');
    }

    public function down()
    {
        $this->forge->dropTable('piece_vehicule', true);
        $this->forge->dropTable('auth_token', true);
        $this->forge->dropColumn('utilisateur', ['password_hash', 'is_admin', 'created_at']);
    }
}
