<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBookingIdToBorrowingsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('borrowings', [
            'booking_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'book_id'
            ],
        ]);

        $this->db->query("ALTER TABLE borrowings ADD CONSTRAINT fk_borrowings_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL ON UPDATE CASCADE;");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE borrowings DROP FOREIGN KEY fk_borrowings_booking;");
        $this->forge->dropColumn('borrowings', 'booking_id');
    }
}
