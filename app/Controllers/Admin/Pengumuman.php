<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengumumanModel;

class Pengumuman extends BaseController
{
    protected $pengumumanModel;

    public function __construct()
    {
        $this->pengumumanModel = new PengumumanModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Manajemen Pengumuman',
            'pengumuman' => $this->pengumumanModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('admin/pengumuman/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Buat Pengumuman Baru'];
        return view('admin/pengumuman/new', $data);
    }

    public function create()
    {
        $this->pengumumanModel->insert([
            'judul'     => $this->request->getPost('judul'),
            'isi'       => $this->request->getPost('isi'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'      => 'Edit Pengumuman',
            'pengumuman' => $this->pengumumanModel->find($id)
        ];

        if (!$data['pengumuman']) return redirect()->to('/admin/pengumuman');

        return view('admin/pengumuman/edit', $data);
    }

    public function update($id = null)
    {
        $this->pengumumanModel->update($id, [
            'judul'     => $this->request->getPost('judul'),
            'isi'       => $this->request->getPost('isi'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->pengumumanModel->delete($id);
        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }
}