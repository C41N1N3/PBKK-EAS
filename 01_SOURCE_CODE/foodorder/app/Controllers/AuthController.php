<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseFoodController
{
    public function login(): string
    {
        return view('auth/login', $this->baseViewData('Masuk - FOODORDER'));
    }

    public function register(): string
    {
        return view('auth/register', $this->baseViewData('Daftar Akun - FOODORDER'));
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user     = (new UserModel($this->db))->findByEmailWithRole($email);

        if (! is_array($user) || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak cocok.');
        }

        if ((int) $user['status'] !== 1) {
            return redirect()->back()->with('error', 'Akun dinonaktifkan oleh administrator.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'role'      => $user['role_name'],
        ]);

        return redirect()->to(self::portalUrl((string) $user['role_name']))
            ->with('success', "Selamat datang kembali, {$user['name']}.");
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[160]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[32]',
            'password'         => 'required|min_length[6]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = $this->db->table('roles')->where('name', 'customer')->get()->getRowArray();
        if (! is_array($role)) {
            return redirect()->back()->with('error', 'Konfigurasi role belum siap.');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'role_id'       => (int) $role['id'],
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT, ['cost' => 12]),
            'status'        => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan masuk dengan akun Anda.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
