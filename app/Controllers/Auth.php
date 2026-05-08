<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            if (session()->get('level') == 'admin') {
                return redirect()->to('/dashboard/admin');
            }
            return redirect()->to('/dashboard/siswa');
        }
        return view('auth/login');
    }

    public function process()
    {
        $users = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $dataUser = $users->where([
            'username' => $username,
        ])->first();

        if ($dataUser) {
            if (password_verify($password, $dataUser['password'])) {
                session()->set([
                    'user_id' => $dataUser['id'],
                    'username' => $dataUser['username'],
                    'level' => $dataUser['level'],
                    'logged_in' => TRUE
                ]);

                if ($dataUser['level'] == 'admin') {
                    return redirect()->to(base_url('dashboard/admin'));
                } else {
                    return redirect()->to(base_url('dashboard/siswa'));
                }
            } else {
                session()->setFlashdata('error', 'Password Salah');
                return redirect()->back();
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->back();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
