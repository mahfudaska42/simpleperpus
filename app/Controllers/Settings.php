<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Pengaturan Perpustakaan',
            'setting' => $this->settingModel->first(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/settings/index', $data);
    }

    public function update()
    {
        if (
            !$this->validate([
                'lama_pinjam' => 'required|numeric',
                'denda_per_hari' => 'required|numeric',
                'maks_denda' => 'required|numeric',
                'maks_buku' => 'required|numeric',
                'batas_booking' => 'required|numeric',
            ])
        ) {
            return redirect()->to('/settings')->withInput();
        }

        $id = $this->request->getVar('id');
        $this->settingModel->save([
            'id' => $id,
            'lama_pinjam' => $this->request->getVar('lama_pinjam'),
            'denda_per_hari' => $this->request->getVar('denda_per_hari'),
            'maks_denda' => $this->request->getVar('maks_denda'),
            'maks_buku' => $this->request->getVar('maks_buku'),
            'batas_booking' => $this->request->getVar('batas_booking'),
        ]);

        session()->setFlashdata('pesan', 'Pengaturan berhasil diperbarui.');
        return redirect()->to('/settings');
    }

    public function addAdmin()
    {
        $userModel = new \App\Models\UserModel();

        if (
            !$this->validate([
                'nama' => 'required',
                'username' => 'required|is_unique[users.username]',
                'password' => 'required|min_length[6]',
                'pass_confirm' => 'required|matches[password]',
            ])
        ) {
            $validation = \Config\Services::validation();
            session()->setFlashdata('error_admin', $validation->listErrors());
            return redirect()->to('/settings')->withInput();
        }

        $userModel->save([
            'nama' => $this->request->getVar('nama'),
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'level' => 'admin'
        ]);

        session()->setFlashdata('pesan', 'Administrator baru berhasil didaftarkan.');
        return redirect()->to('/settings');
    }
}
