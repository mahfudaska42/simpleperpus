<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefactorUsersAndMembersTable extends Migration
{
    public function up()
    {
        // 1. Hapus tabel members
        $this->forge->dropTable('members', true);

        // 2. Tambah field ke tabel users
        $this->forge->addColumn('users', [
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'after' => 'username'
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'nama'
            ],
        ]);
    }

    public function down()
    {
        // Kebalikan dari up
        $this->forge->dropColumn('users', ['nama', 'alamat']);

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('members');
    }
}
