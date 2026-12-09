<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $userId = (int) session()->get('user_id');
        $user   = db_connect()->table('users')->select('status')->where('id', $userId)->get()->getRowArray();
        if (! is_array($user) || (int) $user['status'] !== 1) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun tidak aktif atau sesi berakhir.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
