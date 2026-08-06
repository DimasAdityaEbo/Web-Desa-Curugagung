<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Account extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('id');
        $user = $this->userModel->find($userId);

        $data = [
            'title' => 'Profil Admin',
            'user'  => $user
        ];

        return view('admin/account/index', $data);
    }

    public function update()
    {
        $userId = session()->get('id');
        $user = $this->userModel->find($userId);

        $post = $this->request->getPost();

        $nama = trim($post['nama_lengkap'] ?? '');
        $email = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';
        $password_confirm = $post['password_confirm'] ?? '';

        $errors = [];

        if ($nama === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid.';
        } else {
            // cek apakah email dipakai oleh user lain
            $exists = $this->userModel->where('email', $email)->where('id !=', $userId)->first();
            if ($exists) {
                $errors[] = 'Email sudah digunakan oleh akun lain.';
            }
        }

        if ($password !== '') {
            if (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter.';
            }
            if ($password !== $password_confirm) {
                $errors[] = 'Konfirmasi password tidak cocok.';
            }
        }

        if (!empty($errors)) {
            return redirect()->back()->with('errors', $errors)->withInput();
        }

        $updateData = [
            'nama_lengkap' => $nama,
            'email'        => $email,
            'updated_at'   => date('Y-m-d H:i:s')
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $updateData);

        // Update session email and name
        session()->set('nama_lengkap', $nama);
        session()->set('email', $email);

        return redirect()->to('/admin/account')->with('success', 'Profil berhasil diperbarui.');
    }
}
