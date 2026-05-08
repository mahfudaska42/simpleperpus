<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDendaToBorrowingsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('borrowings', [
            'denda' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0.00,
                'after' => 'status'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('borrowings', 'denda');
    }
}
