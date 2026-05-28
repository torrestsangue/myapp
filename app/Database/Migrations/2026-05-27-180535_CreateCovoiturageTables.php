<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCovoiturageTables extends Migration
{
    public function up()
    {
        // ==========================================
        // 1. TABLE : utilisateur
        // ==========================================
        $this->forge->addField([
            'id_user' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'prenom' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'unique'     => true,
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['conducteur', 'passager', 'les deux'],
            ],
            'telephone' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'photo_profil' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id_user', true);
        $this->forge->createTable('utilisateur');

        // ==========================================
        // 2. TABLE : vehicule
        // ==========================================
        $this->forge->addField([
            'id_vehicule' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'marque' => [
                'type'       => 'VARCHAR',
                'constraint' => '80',
            ],
            'modele' => [
                'type'       => 'VARCHAR',
                'constraint' => '80',
            ],
            'immatriculation' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'unique'     => true,
            ],
            'couleur' => [
                'type'       => 'VARCHAR',
                'constraint' => '40',
                'null'       => true,
            ],
            'categorie' => [
                'type'       => 'VARCHAR',
                'constraint' => '40',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id_vehicule', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('vehicule');

        // ==========================================
        // 3. TABLE : trajet
        // ==========================================
        $this->forge->addField([
            'id_trajet' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'id_vehicule' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'ville_depart' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'ville_arrivee' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'date_trajet' => [
                'type' => 'DATETIME',
            ],
            'nb_places' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'prix_place' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'statut' => [
                'type'       => 'ENUM',
                'constraint' => ['actif', 'complet', 'annule', 'termine'],
                'default'    => 'actif',
            ],
        ]);
        $this->forge->addKey('id_trajet', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_vehicule', 'vehicule', 'id_vehicule', 'CASCADE', 'CASCADE');
        $this->forge->createTable('trajet');

        // ==========================================
        // 4. TABLE : reservation
        // ==========================================
        $this->forge->addField([
            'id_reservation' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'id_trajet' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'date_demande' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
            'statut_reservation' => [
                'type'       => 'ENUM',
                'constraint' => ['en_attente', 'confirmee', 'annulee'],
                'default'    => 'en_attente',
            ],
            'nb_places_reservees' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
        ]);
        $this->forge->addKey('id_reservation', true);
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_trajet', 'trajet', 'id_trajet', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reservation');

        // ==========================================
        // 5. TABLE : paiement
        // ==========================================
        $this->forge->addField([
            'id_paiement' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_reservation' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
                'unique'     => true,
            ],
            'montant' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
            ],
            'date_paiement' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
            'statut_paiement' => [
                'type'       => 'ENUM',
                'constraint' => ['en_attente', 'paye', 'rembourse'],
                'default'    => 'en_attente',
            ],
            'methode' => [
                'type'       => 'ENUM',
                'constraint' => ['carte', 'mobile_money', 'especes'],
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id_paiement', true);
        $this->forge->addForeignKey('id_reservation', 'reservation', 'id_reservation', 'CASCADE', 'CASCADE');
        $this->forge->createTable('paiement');

        // ==========================================
        // 6. TABLE : avis
        // ==========================================
        $this->forge->addField([
            'id_avis' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_reservation' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
                'unique'     => true,
            ],
            'note' => [
                'type'       => 'INT',
                'constraint' => 1, // On gère la contrainte 1 à 5 dans la logique applicative ou via la validation CI4
            ],
            'commentaire' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'date_avis' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('NOW()'),
            ],
        ]);
        $this->forge->addKey('id_avis', true);
        $this->forge->addForeignKey('id_reservation', 'reservation', 'id_reservation', 'CASCADE', 'CASCADE');
        $this->forge->createTable('avis');
    }

    public function down()
    {
        // On supprime les tables dans l'ordre inverse des clés étrangères pour éviter les blocages
        $this->forge->dropTable('avis', true);
        $this->forge->dropTable('paiement', true);
        $this->forge->dropTable('reservation', true);
        $this->forge->dropTable('trajet', true);
        $this->forge->dropTable('vehicule', true);
        $this->forge->dropTable('utilisateur', true);
    }
}