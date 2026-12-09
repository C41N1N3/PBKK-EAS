<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('logged_in')) {
            return $this->redirectDashboard();
        }

        return view('auth/login', ['title' => 'Masuk — LEARNHUB']);
    }

    public function login(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findWithRoleByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak valid.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda belum aktif. Silakan hubungi Administrator.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in'       => true,
            'user_id'         => (int) $user['id'],
            'name'            => $user['name'],
            'email'           => $user['email'],
            'identifier_code' => $user['identifier_code'],
            'role'            => $user['role_name'],
            'role_label'      => $user['role_label'],
            'is_active'       => 1,
        ]);

        $userModel->update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        ActivityLogger::log('LOGIN', 'Pengguna berhasil masuk ke sistem.', 'user', (int) $user['id'], (int) $user['id']);

        return $this->redirectDashboard()->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function registerForm()
    {
        if (session()->get('logged_in')) {
            return $this->redirectDashboard();
        }

        return view('auth/register', ['title' => 'Daftar Mahasiswa — LEARNHUB']);
    }

    public function register(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'identifier_code'  => 'required|min_length[5]|max_length[32]',
            'password'         => 'required|min_length[8]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $studentRole = db_connect()->table('roles')->where('name', 'mahasiswa')->get()->getRowArray();
        if (! $studentRole) {
            return redirect()->back()->with('error', 'Peran mahasiswa belum tersedia di sistem.');
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'role_id'         => (int) $studentRole['id'],
            'name'            => trim((string) $this->request->getPost('name')),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'identifier_code' => trim((string) $this->request->getPost('identifier_code')),
            'password_hash'   => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'bio'             => 'Mahasiswa terdaftar di LEARNHUB.',
            'is_active'       => 1,
        ], true);

        ActivityLogger::log('REGISTER', 'Pendaftaran akun mahasiswa baru.', 'user', (int) $userId, (int) $userId);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun Anda.');
    }

    public function logout(): RedirectResponse
    {
        $userId = session()->get('user_id') ? (int) session()->get('user_id') : null;
        if ($userId) {
            ActivityLogger::log('LOGOUT', 'Pengguna keluar dari sistem.', 'user', $userId, $userId);
        }
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari LEARNHUB.');
    }

    public function redirectDashboard(): RedirectResponse
    {
        return match (session()->get('role')) {
            'admin'     => redirect()->to('/admin/dashboard'),
            'dosen'     => redirect()->to('/dosen/dashboard'),
            'mahasiswa' => redirect()->to('/mahasiswa/dashboard'),
            default     => redirect()->to('/login'),
        };
    }
}
