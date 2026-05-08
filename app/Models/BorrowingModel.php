<?php

namespace App\Models;

use CodeIgniter\Model;

class BorrowingModel extends Model
{
    protected $table = 'borrowings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'book_id', 'booking_id', 'tgl_pinjam', 'tgl_kembali', 'status', 'denda'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getBorrowings($id = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('borrowings.*, users.nama as nama_peminjam, books.judul as judul_buku');
        $builder->join('users', 'users.id = borrowings.user_id');
        $builder->join('books', 'books.id = borrowings.book_id');

        if ($id === false) {
            return $builder->get()->getResultArray();
        }

        return $builder->where(['borrowings.id' => $id])->get()->getRowArray();
    }
}
