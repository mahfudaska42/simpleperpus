<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class FindBooks extends BaseController
{
    public function index()
    {
        $bookModel = new \App\Models\BookModel();
        $bookingModel = new \App\Models\BookingModel();
        $bookingModel->clearExpired();

        $keyword = $this->request->getVar('keyword');

        if ($keyword) {
            $bookModel->like('judul', $keyword)->orLike('penulis', $keyword);
        }

        $userId = session()->get('user_id');
        $myBookings = $bookingModel->where('user_id', $userId)->where('status', 'booked')->findAll();
        $bookedBookIds = array_column($myBookings, 'book_id');

        $data = [
            'title' => 'Cari Buku',
            'books' => $bookModel->paginate(10, 'books'),
            'pager' => $bookModel->pager,
            'keyword' => $keyword,
            'bookedBookIds' => $bookedBookIds
        ];

        return view('siswa/findbooks', $data);
    }

    public function book($id)
    {
        $bookModel = new \App\Models\BookModel();
        $bookingModel = new \App\Models\BookingModel();
        $settingModel = new \App\Models\SettingModel();
        $borrowingModel = new \App\Models\BorrowingModel();

        $userId = session()->get('user_id');
        $setting = $settingModel->first();

        // 1. Cek apakah buku ada dan stok tersedia
        $book = $bookModel->find($id);
        if (!$book || $book['stock'] <= 0) {
            session()->setFlashdata('error', 'Maaf, stok buku sedang habis.');
            return redirect()->back();
        }

        // 2. Cek apakah user sudah meminjam/booking buku ini
        $alreadyBorrowed = $borrowingModel->where(['user_id' => $userId, 'book_id' => $id, 'status' => 'dipinjam'])->first();
        $alreadyBooked = $bookingModel->where(['user_id' => $userId, 'book_id' => $id, 'status' => 'booked'])->first();

        if ($alreadyBorrowed || $alreadyBooked) {
            session()->setFlashdata('error', 'Anda sudah meminjam atau membooking buku ini.');
            return redirect()->back();
        }

        // 3. Cek apakah user melebihi maksimal buku yang dipinjam/booking
        $countActive = $borrowingModel->where(['user_id' => $userId, 'status' => 'dipinjam'])->countAllResults();
        $countBooked = $bookingModel->where(['user_id' => $userId, 'status' => 'booked'])->countAllResults();

        if (($countActive + $countBooked) >= $setting['maks_buku']) {
            session()->setFlashdata('error', 'Anda sudah mencapai batas maksimal peminjaman & booking (' . $setting['maks_buku'] . ' buku).');
            return redirect()->back();
        }

        // 4. Proses Booking
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', strtotime("+" . $setting['batas_booking'] . " hours"));

        $db = \Config\Database::connect();
        $db->transStart();

        $bookingModel->save([
            'user_id' => $userId,
            'book_id' => $id,
            'booking_at' => $now,
            'expires_at' => $expires,
            'status' => 'booked'
        ]);

        // Kurangi stok buku
        $bookModel->update($id, ['stock' => $book['stock'] - 1]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal melakukan booking. Silakan coba lagi.');
        } else {
            session()->setFlashdata('pesan', 'Booking berhasil! Harap ambil buku di perpustakaan sebelum ' . date('d/m/Y H:i', strtotime($expires)));
        }

        return redirect()->back();
    }

    public function cancel($id)
    {
        $bookingModel = new \App\Models\BookingModel();
        $bookModel = new \App\Models\BookModel();
        $userId = session()->get('user_id');

        $booking = $bookingModel->where(['user_id' => $userId, 'book_id' => $id, 'status' => 'booked'])->first();

        if ($booking) {
            $db = \Config\Database::connect();
            $db->transStart();

            $bookingModel->update($booking['id'], ['status' => 'cancelled']);

            // Kembalikan stok buku
            $book = $bookModel->find($id);
            $bookModel->update($id, ['stock' => $book['stock'] + 1]);

            $db->transComplete();

            session()->setFlashdata('pesan', 'Booking buku berhasil dibatalkan.');
        }

        return redirect()->back();
    }
}
