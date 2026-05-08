<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBatasBookingToSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'batas_booking' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 24, // jam
                'after' => 'maks_buku'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('settings', 'batas_booking');
    }
}
