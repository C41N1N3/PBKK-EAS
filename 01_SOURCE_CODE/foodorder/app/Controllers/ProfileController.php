<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Services\UploadService;

class ProfileController extends BaseFoodController
{
    public function index(): string
    {
        $user = (new UserModel($this->db))->findWithRole((int) session()->get('user_id')) ?? [];

        return view('customer/profile', $this->baseViewData('Profil Saya - FOODORDER', [
            'user' => $user,
        ]));
    }

    public function update()
    {
        $id = (int) session()->get('user_id');
        $rules = [
            'name'    => 'required|min_length[3]|max_length[120]',
            'email'   => "required|valid_email|max_length[160]|is_unique[users.email,id,{$id}]",
            'phone'   => 'permit_empty|max_length[32]',
            'address' => 'permit_empty|max_length[500]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/profile')->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel($this->db))->find($id);
        $up   = (new UploadService())->storeImage($this->request->getFile('avatar'), 'avatars', 'avatar_' . $id, 2);
        if (! $up['ok']) {
            return redirect()->to('/profile')->with('error', $up['error']);
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->db->table('users')->where('id', $id)->update([
            'name'       => $name,
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'      => trim((string) $this->request->getPost('phone')) ?: null,
            'address'    => trim((string) $this->request->getPost('address')) ?: null,
            'avatar'     => $up['filename'] ?? ($user['avatar'] ?? null),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        session()->set('name', $name);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $id = (int) session()->get('user_id');
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]|max_length[72]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/profile')->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel($this->db))->find($id);
        if (! is_array($user) || ! password_verify((string) $this->request->getPost('current_password'), (string) $user['password_hash'])) {
            return redirect()->to('/profile')->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $this->db->table('users')->where('id', $id)->update([
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_BCRYPT, ['cost' => 12]),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/profile')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
