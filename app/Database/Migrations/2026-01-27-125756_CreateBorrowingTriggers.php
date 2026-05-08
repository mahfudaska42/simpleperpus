<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBorrowingTriggers extends Migration
{
    public function up()
    {
        // Trigger saat buku dipinjam (stok berkurang)
        $this->db->query("
            CREATE TRIGGER tr_borrow_book 
            AFTER INSERT ON borrowings
            FOR EACH ROW 
            BEGIN
                UPDATE books SET stock = stock - 1 WHERE id = NEW.book_id;
            END;
        ");

        // Trigger saat buku dikembalikan (stok bertambah)
        $this->db->query("
            CREATE TRIGGER tr_return_book 
            AFTER UPDATE ON borrowings
            FOR EACH ROW 
            BEGIN
                IF NEW.status = 'kembali' AND OLD.status = 'dipinjam' THEN
                    UPDATE books SET stock = stock + 1 WHERE id = NEW.book_id;
                END IF;
            END;
        ");
    }

    public function down()
    {
        $this->db->query("DROP TRIGGER IF EXISTS tr_borrow_book;");
        $this->db->query("DROP TRIGGER IF EXISTS tr_return_book;");
    }
}
