<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $user      = $userModel->findWithRoleById((int) session()->get('user_id'));

        return view('profile/index', [
            'title' => 'Profil Saya — LEARNHUB',
            'user'  => $user,
        ]);
    }

    public function update(): RedirectResponse
    {
        $userId = (int) session()->get('user_id');
        $rules  = [
            'name'            => 'required|min_length[3]|max_length[120]',
            'identifier_code' => 'permit_empty|max_length[32]',
            'bio'             => 'permit_empty|max_length[500]',
            'new_password'    => 'permit_empty|min_length[8]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'            => trim((string) $this->request->getPost('name')),
            'identifier_code' => trim((string) $this->request->getPost('identifier_code')),
            'bio'             => trim((string) $this->request->getPost('bio')),
        ];

        $newPassword = (string) $this->request->getPost('new_password');
        if ($newPassword !== '') {
            $data['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        (new UserModel())->update($userId, $data);
        session()->set('name', $data['name']);
        session()->set('identifier_code', $data['identifier_code']);

        ActivityLogger::log('PROFILE_UPDATE', 'Memperbarui informasi profil pribadi.', 'user', $userId);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
