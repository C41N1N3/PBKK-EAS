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
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $userId = (int) session()->get('user_id');
        $user   = db_connect()->table('users')
            ->select('users.id, users.is_active, roles.name as role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $userId)
            ->get()
            ->getRowArray();

        if (! $user || (int) $user['is_active'] !== 1) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif atau sesi telah berakhir.');
        }

        session()->set('role', $user['role_name']);
        session()->set('is_active', (int) $user['is_active']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
