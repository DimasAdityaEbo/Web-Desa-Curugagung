<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Manajemen Kategori',
            'kategori'  => $this->kategoriModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('admin/kategori/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Kategori Baru'];
        return view('admin/kategori/new', $data);
    }

    public function create()
    {
        $nama = $this->request->getPost('nama_kategori');

        $this->kategoriModel->insert([
            'nama_kategori' => $nama,
            'slug'          => url_title($nama, '-', true),
            'tipe'          => $this->request->getPost('tipe')
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'     => 'Edit Kategori',
            'kategori'  => $this->kategoriModel->find($id)
        ];

        if (!$data['kategori']) return redirect()->to('/admin/kategori');

        return view('admin/kategori/edit', $data);
    }

    public function update($id = null)
    {
        $nama = $this->request->getPost('nama_kategori');

        $this->kategoriModel->update($id, [
            'nama_kategori' => $nama,
            'slug'          => url_title($nama, '-', true),
            'tipe'          => $this->request->getPost('tipe')
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}