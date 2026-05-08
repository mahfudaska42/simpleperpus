<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $segment = $request->getUri()->getSegment(2); // dashboard/[role]
        $userLevel = session()->get('level');

        if ($segment == 'admin' && $userLevel !== 'admin') {
            return redirect()->to('/dashboard/siswa');
        }

        if ($segment == 'siswa' && $userLevel !== 'siswa') {
            return redirect()->to('/dashboard/admin');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing here
    }
}
