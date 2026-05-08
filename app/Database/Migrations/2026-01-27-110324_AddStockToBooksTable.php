<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStockToBooksTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('books', [
            'stock' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'after' => 'penulis'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('books', 'stock');
    }
}
