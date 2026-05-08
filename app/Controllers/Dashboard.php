<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function admin()
    {
        $bookModel = new \App\Models\BookModel();
        $userModel = new \App\Models\UserModel();

        $borrowingModel = new \App\Models\BorrowingModel();

        $bookingModel = new \App\Models\BookingModel();

        $data = [
            'total_members' => $userModel->where('level', 'siswa')->countAllResults(),
            'total_stock' => $bookModel->selectSum('stock')->get()->getRow()->stock ?? 0,
            'total_borrowings' => $borrowingModel->where('status', 'dipinjam')->countAllResults(),
            'total_bookings' => $bookingModel->where('status', 'booked')->countAllResults()
        ];

        return view('admin/dashboard', $data);
    }

    public function siswa()
    {
        $userId = session()->get('user_id');
        $borrowingModel = new \App\Models\BorrowingModel();

        $curLoans = $borrowingModel->where('user_id', $userId)->where('status', 'dipinjam')->countAllResults();
        $totalRead = $borrowingModel->where('user_id', $userId)->countAllResults();
        $dendaRow = $borrowingModel->selectSum('denda')->where('user_id', $userId)->get()->getRow();
        $totalDenda = $dendaRow ? $dendaRow->denda : 0;

        $aktif = $borrowingModel->select('borrowings.*, books.judul as judul_buku')
            ->join('books', 'books.id = borrowings.book_id')
            ->where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->limit(5)
            ->get()
            ->getResultArray();

        $bookingModel = new \App\Models\BookingModel();
        $totalBooking = $bookingModel->where('user_id', $userId)->where('status', 'booked')->countAllResults();

        $data = [
            'sedang_dipinjam' => $curLoans,
            'total_membaca' => $totalRead,
            'total_denda' => $totalDenda,
            'total_booking' => $totalBooking,
            'peminjaman_aktif' => $aktif
        ];

        return view('siswa/dashboard', $data);
    }
}
