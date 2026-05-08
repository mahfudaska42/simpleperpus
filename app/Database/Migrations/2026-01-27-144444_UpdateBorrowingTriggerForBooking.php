<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateBorrowingTriggerForBooking extends Migration
{
    public function up()
    {
        // Drop existing trigger
        $this->db->query("DROP TRIGGER IF EXISTS tr_borrow_book;");

        // Create updated trigger
        // Logic: Only reduce stock if booking_id is NULL
        // Because if it's NOT NULL, stock was already reduced when booking was made.
        $this->db->query("
            CREATE TRIGGER tr_borrow_book 
            AFTER INSERT ON borrowings
            FOR EACH ROW 
            BEGIN
                IF NEW.booking_id IS NULL THEN
                    UPDATE books SET stock = stock - 1 WHERE id = NEW.book_id;
                END IF;
            END;
        ");
    }

    public function down()
    {
        $this->db->query("DROP TRIGGER IF EXISTS tr_borrow_book;");

        // Restore original trigger
        $this->db->query("
            CREATE TRIGGER tr_borrow_book 
            AFTER INSERT ON borrowings
            FOR EACH ROW 
            BEGIN
                UPDATE books SET stock = stock - 1 WHERE id = NEW.book_id;
            END;
        ");
    }
}
