<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Members extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $keyword = $this->request->getVar('keyword');

        // Filter level = 'siswa'
        $query = $this->userModel->where('level', 'siswa');

        if ($keyword) {
            $query->groupStart()
                ->like('nama', $keyword)
                ->orLike('username', $keyword)
                ->orLike('alamat', $keyword)
                ->groupEnd();
        }

        $data = [
            'title' => 'Daftar Anggota',
            'members' => $query->paginate(10, 'members'),
            'pager' => $this->userModel->pager,
            'keyword' => $keyword
        ];
        return view('admin/members/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Anggota',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/members/create', $data);
    }

    public function store()
    {
        if (
            !$this->validate([
                'username' => [
                    'rules' => 'required|is_unique[users.username]',
                    'errors' => [
                        'required' => '{field} harus diisi.',
                        'is_unique' => '{field} sudah digunakan.'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[5]',
                    'errors' => [
                        'required' => '{field} harus diisi.',
                        'min_length' => '{field} minimal 5 karakter.'
                    ]
                ],
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'alamat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ]
            ])
        ) {
            return redirect()->to('/members/create')->withInput();
        }

        $this->userModel->save([
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'nama' => $this->request->getVar('nama'),
            'alamat' => $this->request->getVar('alamat'),
            'level' => 'siswa'
        ]);

        session()->setFlashdata('pesan', 'Data anggota berhasil ditambahkan.');
        return redirect()->to('/members');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Ubah Anggota',
            'validation' => \Config\Services::validation(),
            'member' => $this->userModel->find($id)
        ];
        return view('admin/members/edit', $data);
    }

    public function update($id)
    {
        $userOld = $this->userModel->find($id);
        if ($userOld['username'] == $this->request->getVar('username')) {
            $rule_username = 'required';
        } else {
            $rule_username = 'required|is_unique[users.username]';
        }

        if (
            !$this->validate([
                'username' => [
                    'rules' => $rule_username,
                    'errors' => [
                        'required' => '{field} harus diisi.',
                        'is_unique' => '{field} sudah digunakan.'
                    ]
                ],
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ],
                'alamat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi.'
                    ]
                ]
            ])
        ) {
            return redirect()->to('/members/edit/' . $id)->withInput();
        }

        $dataUpdate = [
            'id' => $id,
            'username' => $this->request->getVar('username'),
            'nama' => $this->request->getVar('nama'),
            'alamat' => $this->request->getVar('alamat')
        ];

        if ($this->request->getVar('password')) {
            $dataUpdate['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->save($dataUpdate);

        session()->setFlashdata('pesan', 'Data anggota berhasil diubah.');
        return redirect()->to('/members');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        session()->setFlashdata('pesan', 'Data anggota berhasil dihapus.');
        return redirect()->to('/members');
    }
}
