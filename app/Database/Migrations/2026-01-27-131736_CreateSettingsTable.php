<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'lama_pinjam' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 7, // hari
            ],
            'denda_per_hari' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 1000.00,
            ],
            'maks_denda' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 50000.00,
            ],
            'maks_buku' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 3,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');

        // Seed initial data
        $db = \Config\Database::connect();
        $db->table('settings')->insert([
            'lama_pinjam' => 7,
            'denda_per_hari' => 1000,
            'maks_denda' => 50000,
            'maks_buku' => 3,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
