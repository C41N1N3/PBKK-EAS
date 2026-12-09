<?php

namespace App\Filters;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $userId = (int) session()->get('user_id');
        $user   = db_connect()->table('users u')
            ->select('u.status, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();

        if (! is_array($user) || (int) $user['status'] !== 1) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun tidak aktif atau sesi berakhir.');
        }

        $allowed = $arguments ?? [];
        if ($allowed !== [] && ! in_array($user['role_name'], $allowed, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', ['message' => 'Anda tidak memiliki hak akses ke halaman ini.']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
