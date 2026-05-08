<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BorrowingModel;
use App\Models\UserModel;
use App\Models\BookModel;

class Borrowings extends BaseController
{
    protected $borrowingModel;
    protected $userModel;
    protected $bookModel;

    public function __construct()
    {
        $this->borrowingModel = new BorrowingModel();
        $this->userModel = new UserModel();
        $this->bookModel = new BookModel();
    }

    public function index()
    {
        $keyword = $this->request->getVar('keyword');

        $builder = $this->borrowingModel->builder();
        $builder->select('borrowings.*, users.nama as nama_peminjam, books.judul as judul_buku');
        $builder->join('users', 'users.id = borrowings.user_id');
        $builder->join('books', 'books.id = borrowings.book_id');

        if ($keyword) {
            $builder->groupStart()
                ->like('users.nama', $keyword)
                ->orLike('books.judul', $keyword)
                ->groupEnd();
        }

        $builder->orderBy('borrowings.created_at', 'DESC');

        $data = [
            'title' => 'Data Peminjaman',
            'borrowings' => $this->borrowingModel->paginate(10, 'borrowings'),
            'pager' => $this->borrowingModel->pager,
            'keyword' => $keyword
        ];
        return view('admin/borrowings/index', $data);
    }

    public function returns()
    {
        $keyword = $this->request->getVar('keyword');

        $builder = $this->borrowingModel->builder();
        $builder->select('borrowings.*, users.nama as nama_peminjam, books.judul as judul_buku');
        $builder->join('users', 'users.id = borrowings.user_id');
        $builder->join('books', 'books.id = borrowings.book_id');
        $builder->where('status', 'dipinjam');

        if ($keyword) {
            $builder->groupStart()
                ->like('users.nama', $keyword)
                ->orLike('books.judul', $keyword)
                ->groupEnd();
        }

        $borrowings = $this->borrowingModel->paginate(10, 'returns');

        $settingModel = new \App\Models\SettingModel();
        $setting = $settingModel->first();

        // Hitung denda sementara untuk tampilan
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

        $data = [
            'title' => 'Data Pengembalian',
            'borrowings' => $borrowings,
            'pager' => $this->borrowingModel->pager,
            'keyword' => $keyword
        ];
        return view('admin/borrowings/returns', $data);
    }

    public function create()
    {
        $settingModel = new \App\Models\SettingModel();
        $data = [
            'title' => 'Tambah Peminjaman',
            'validation' => \Config\Services::validation(),
            'setting' => $settingModel->first()
        ];
        return view('admin/borrowings/create', $data);
    }

    public function store()
    {
        if (
            !$this->validate([
                'user_id' => 'required',
                'book_id' => 'required',
                'tgl_pinjam' => 'required',
                'tgl_kembali' => 'required'
            ])
        ) {
            return redirect()->to('/borrowings/create')->withInput();
        }

        // Ambil pengaturan
        $settingModel = new \App\Models\SettingModel();
        $setting = $settingModel->first();

        // Cek jumlah buku yang sedang dipinjam oleh user
        $userId = $this->request->getVar('user_id');
        $jumlahPinjam = $this->borrowingModel->where([
            'user_id' => $userId,
            'status' => 'dipinjam'
        ])->countAllResults();

        if ($jumlahPinjam >= $setting['maks_buku']) {
            session()->setFlashdata('error', 'Siswa sudah mencapai batas maksimal peminjaman (' . $setting['maks_buku'] . ' buku). Harap kembalikan buku terlebih dahulu.');
            return redirect()->to('/borrowings/create')->withInput();
        }

        // Cek stok buku
        $book = $this->bookModel->find($this->request->getVar('book_id'));
        if ($book['stock'] <= 0) {
            session()->setFlashdata('error', 'Stok buku habis.');
            return redirect()->to('/borrowings/create')->withInput();
        }

        // Simpan peminjaman (Stok akan otomatis berkurang lewat DB Trigger)
        $this->borrowingModel->save([
            'user_id' => $this->request->getVar('user_id'),
            'book_id' => $this->request->getVar('book_id'),
            'tgl_pinjam' => $this->request->getVar('tgl_pinjam'),
            'tgl_kembali' => $this->request->getVar('tgl_kembali'),
            'status' => 'dipinjam'
        ]);

        session()->setFlashdata('pesan', 'Transaksi peminjaman berhasil.');
        return redirect()->to('/borrowings');
    }

    public function returnBook($id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if ($borrowing && $borrowing['status'] == 'dipinjam') {

            // Hitung denda
            $settingModel = new \App\Models\SettingModel();
            $setting = $settingModel->first();

            $tgl_kembali = new \DateTime($borrowing['tgl_kembali']);
            $tgl_skrg = new \DateTime(date('Y-m-d'));
            $final_denda = 0;

            if ($tgl_skrg > $tgl_kembali) {
                $selisih = $tgl_skrg->diff($tgl_kembali)->days;
                $final_denda = $selisih * $setting['denda_per_hari'];
                if ($final_denda > $setting['maks_denda']) {
                    $final_denda = $setting['maks_denda'];
                }
            }

            // Update status peminjaman (Stok buku akan otomatis bertambah lewat DB Trigger)
            $this->borrowingModel->save([
                'id' => $id,
                'status' => 'kembali',
                'denda' => $final_denda
            ]);

            session()->setFlashdata('pesan', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($final_denda, 0, ',', '.'));
        }
        return redirect()->to('/borrowings/returns');
    }

    // AJAX Search for Members
    public function searchMembers()
    {
        $keyword = $this->request->getVar('term');
        $members = $this->userModel->where('level', 'siswa')
            ->like('nama', $keyword)
            ->findAll(10);

        $data = [];
        foreach ($members as $m) {
            $data[] = [
                'id' => $m['id'],
                'text' => $m['nama'] . ' (' . $m['username'] . ')'
            ];
        }
        return $this->response->setJSON($data);
    }

    // AJAX Search for Books
    public function searchBooks()
    {
        $keyword = $this->request->getVar('term');
        $books = $this->bookModel->like('judul', $keyword)
            ->where('stock >', 0)
            ->findAll(10);

        $data = [];
        foreach ($books as $b) {
            $data[] = [
                'id' => $b['id'],
                'text' => $b['judul'] . ' (Stok: ' . $b['stock'] . ')'
            ];
        }
        return $this->response->setJSON($data);
    }

    public function bookings()
    {
        $bookingModel = new \App\Models\BookingModel();
        // Clear expired before showing
        $bookingModel->clearExpired();

        $data = [
            'title' => 'Daftar Booking Buku',
            'bookings' => $bookingModel->select('bookings.*, users.nama as nama_peminjam, books.judul as judul_buku')
                ->join('users', 'users.id = bookings.user_id')
                ->join('books', 'books.id = bookings.book_id')
                ->where('bookings.status', 'booked')
                ->findAll()
        ];

        return view('admin/borrowings/bookings', $data);
    }

    public function takeBooking($id)
    {
        $bookingModel = new \App\Models\BookingModel();
        $settingModel = new \App\Models\SettingModel();

        $booking = $bookingModel->find($id);

        if ($booking && $booking['status'] == 'booked') {
            $setting = $settingModel->first();

            $db = \Config\Database::connect();
            $db->transStart();

            // 1. Update booking status
            $bookingModel->update($id, ['status' => 'taken']);

            // 2. Create borrowing record
            $tgl_pinjam = date('Y-m-d');
            $tgl_kembali = date('Y-m-d', strtotime("+" . $setting['lama_pinjam'] . " days"));

            $this->borrowingModel->save([
                'user_id' => $booking['user_id'],
                'book_id' => $booking['book_id'],
                'booking_id' => $booking['id'],
                'tgl_pinjam' => $tgl_pinjam,
                'tgl_kembali' => $tgl_kembali,
                'status' => 'dipinjam'
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                session()->setFlashdata('error', 'Gagal memproses booking.');
            } else {
                session()->setFlashdata('pesan', 'Booking berhasil dikonversi menjadi peminjaman.');
            }
        }

        return redirect()->to('/borrowings/bookings');
    }
}
