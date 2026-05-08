<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'book_id', 'booking_at', 'expires_at', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveBookings()
    {
        return $this->select('bookings.*, books.judul as judul_buku, users.nama as nama_peminjam')
            ->join('books', 'books.id = bookings.book_id')
            ->join('users', 'users.id = bookings.user_id')
            ->where('bookings.status', 'booked')
            ->findAll();
    }

    public function clearExpired()
    {
        $now = date('Y-m-d H:i:s');
        $expired = $this->where('status', 'booked')->where('expires_at <', $now)->findAll();

        if (!empty($expired)) {
            $bookModel = new \App\Models\BookModel();
            $db = \Config\Database::connect();
            foreach ($expired as $e) {
                $db->transStart();
                $this->update($e['id'], ['status' => 'expired']);

                // Kembalikan stok
                $book = $bookModel->find($e['book_id']);
                if ($book) {
                    $bookModel->update($e['book_id'], ['stock' => $book['stock'] + 1]);
                }
                $db->transComplete();
            }
        }
    }
}
