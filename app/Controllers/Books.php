<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookModel;

class Books extends BaseController
{
    protected $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function index()
    {
        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $this->bookModel->like('judul', $keyword)->orLike('penulis', $keyword);
        }

        $data = [
            'title' => 'Daftar Buku',
            'books' => $this->bookModel->paginate(10, 'books'),
            'pager' => $this->bookModel->pager,
            'keyword' => $keyword
        ];
        return view('admin/books/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Buku',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/books/create', $data);
    }

    public function store()
    {
        if (
            !$this->validate([
                'judul' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'penulis' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'foto' => [
                    'rules' => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                    'errors' => [
                        'max_size' => 'Ukuran gambar terlalu besar',
                        'is_image' => 'Yang anda pilih bukan gambar',
                        'mime_in' => 'Yang anda pilih bukan gambar'
                    ]
                ],
                'stock' => [
                    'rules' => 'required|numeric',
                    'errors' => [
                        'required' => '{field} harus diisi.',
                        'numeric' => '{field} harus berupa angka.'
                    ]
                ]
            ])
        ) {
            return redirect()->to('/books/create')->withInput();
        }

        $fileFoto = $this->request->getFile('foto');

        // Default value if no image
        $namaFoto = null;

        if ($fileFoto->getError() == 4) {
            $namaFoto = null;
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img', $namaFoto);
        }

        $this->bookModel->save([
            'judul' => $this->request->getVar('judul'),
            'penulis' => $this->request->getVar('penulis'),
            'stock' => $this->request->getVar('stock'),
            'foto' => $namaFoto
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
        return redirect()->to('/books');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Ubah Buku',
            'validation' => \Config\Services::validation(),
            'book' => $this->bookModel->find($id)
        ];
        return view('admin/books/edit', $data);
    }

    public function update($id)
    {
        if (
            !$this->validate([
                'judul' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'penulis' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'foto' => [
                    'rules' => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                    'errors' => [
                        'max_size' => 'Ukuran gambar terlalu besar',
                        'is_image' => 'Yang anda pilih bukan gambar',
                        'mime_in' => 'Yang anda pilih bukan gambar'
                    ]
                ],
                'stock' => [
                    'rules' => 'required|numeric',
                    'errors' => [
                        'required' => '{field} harus diisi.',
                        'numeric' => '{field} harus berupa angka.'
                    ]
                ]
            ])
        ) {
            return redirect()->to('/books/edit/' . $id)->withInput();
        }

        $fileFoto = $this->request->getFile('foto');
        $oldFoto = $this->request->getVar('oldFoto');

        if ($fileFoto->getError() == 4) {
            $namaFoto = $oldFoto;
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img', $namaFoto);

            // Delete old file if it exists and is not null
            if ($oldFoto && file_exists('img/' . $oldFoto)) {
                unlink('img/' . $oldFoto);
            }
        }

        $this->bookModel->save([
            'id' => $id,
            'judul' => $this->request->getVar('judul'),
            'penulis' => $this->request->getVar('penulis'),
            'stock' => $this->request->getVar('stock'),
            'foto' => $namaFoto
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diubah.');
        return redirect()->to('/books');
    }

    public function delete($id)
    {
        $book = $this->bookModel->find($id);

        // Delete photo if exists
        if ($book['foto'] && file_exists('img/' . $book['foto'])) {
            unlink('img/' . $book['foto']);
        }

        $this->bookModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('/books');
    }

    public function print()
    {
        $data = [
            'books' => $this->bookModel->findAll()
        ];
        return view('admin/books/print', $data);
    }
}
