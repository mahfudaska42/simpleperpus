<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BorrowingModel;
use App\Models\SettingModel;

class Siswa extends BaseController
{
    protected $borrowingModel;
    protected $settingModel;

    public function __construct()
    {
        $this->borrowingModel = new BorrowingModel();
        $this->settingModel = new SettingModel();
    }

    public function loans()
    {
        $userId = session()->get('user_id');
        $keyword = $this->request->getVar('keyword');
        $bookingModel = new \App\Models\BookingModel();

        // Auto clear expired bookings when user visits loans page
        $bookingModel->clearExpired();

        // Fetch Loans
        $builder = $this->borrowingModel->builder();
        $builder->select('borrowings.*, books.judul as judul_buku, books.penulis');
        $builder->join('books', 'books.id = borrowings.book_id');
        $builder->where('user_id', $userId);
        $builder->where('status', 'dipinjam');

        if ($keyword) {
            $builder->like('books.judul', $keyword);
        }

        $borrowings = $this->borrowingModel->paginate(10, 'loans');
        $setting = $this->settingModel->first();

        // Calculate potential fines
        foreach ($borrowings as &$b) {
            $tgl_kembali = new \DateTime($b['tgl_kembali']);
            $tgl_skrg = new \DateTime(date('Y-m-d'));

            if ($tgl_skrg > $tgl_kembali) {
                $selisih = $tgl_skrg->diff($tgl_kembali)->days;
                $denda = $selisih * $setting['denda_per_hari'];
                if ($denda > $setting['maks_denda']) {
                    $denda = $setting['maks_denda'];
                }
                $b['denda_sementara'] = $denda;
            } else {
                $b['denda_sementara'] = 0;
            }
        }

        // Fetch Bookings
        $bookings = $bookingModel->select('bookings.*, books.judul as judul_buku, books.penulis')
            ->join('books', 'books.id = bookings.book_id')
            ->where('user_id', $userId)
            ->where('bookings.status', 'booked')
            ->findAll();

        $data = [
            'title' => 'Peminjaman Saya',
            'borrowings' => $borrowings,
            'bookings' => $bookings,
            'pager' => $this->borrowingModel->pager,
            'keyword' => $keyword
        ];

        return view('siswa/loans', $data);
    }

    public function history()
    {
        $userId = session()->get('user_id');
        $keyword = $this->request->getVar('keyword');

        $builder = $this->borrowingModel->builder();
        $builder->select('borrowings.*, books.judul as judul_buku, books.penulis');
        $builder->join('books', 'books.id = borrowings.book_id');
        $builder->where('user_id', $userId);

        if ($keyword) {
            $builder->like('books.judul', $keyword);
        }

        $builder->orderBy('borrowings.created_at', 'DESC');

        $data = [
            'title' => 'Riwayat Peminjaman',
            'borrowings' => $this->borrowingModel->paginate(10, 'history'),
            'pager' => $this->borrowingModel->pager,
            'keyword' => $keyword
        ];

        return view('siswa/history', $data);
    }

    public function profile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Profil Saya',
            'user' => $userModel->find($userId)
        ];

        return view('siswa/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        $rules = [
            'username' => "required|is_unique[users.username,id,{$userId}]",
            'alamat' => 'required',
        ];

        if ($this->request->getVar('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['pass_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            $validation = \Config\Services::validation();
            session()->setFlashdata('error', $validation->listErrors());
            return redirect()->back()->withInput();
        }

        $dataUpdate = [
            'id' => $userId,
            'username' => $this->request->getVar('username'),
            'alamat' => $this->request->getVar('alamat')
        ];

        if ($this->request->getVar('password')) {
            $dataUpdate['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }

        $userModel->save($dataUpdate);

        session()->setFlashdata('pesan', 'Profil berhasil diperbarui.');
        return redirect()->to('/siswa/profile');
    }
}
