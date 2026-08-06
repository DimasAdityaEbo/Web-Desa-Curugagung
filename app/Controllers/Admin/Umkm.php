<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UmkmModel;

class Umkm extends BaseController
{
    protected $umkmModel;

    public function __construct()
    {
        $this->umkmModel = new UmkmModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen UMKM Desa',
            'umkm'  => $this->umkmModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('admin/umkm/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Data UMKM'];
        return view('admin/umkm/new', $data);
    }

    public function create()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/umkm', $namaFoto);
        }

        $this->umkmModel->insert([
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'pemilik'    => $this->request->getPost('pemilik'),
            'produk'     => $this->request->getPost('produk'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'foto'       => $namaFoto,
            'lokasi'     => $this->request->getPost('lokasi'),
            'kontak'     => $this->request->getPost('kontak'),
        ]);

        return redirect()->to('/admin/umkm')->with('success', 'Data UMKM berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title' => 'Edit Data UMKM',
            'umkm'  => $this->umkmModel->find($id)
        ];

        if (!$data['umkm']) return redirect()->to('/admin/umkm');

        return view('admin/umkm/edit', $data);
    }

    public function update($id = null)
    {
        $umkmLama = $this->umkmModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $umkmLama['foto'];

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/umkm', $namaFoto);

            if ($umkmLama['foto'] && file_exists(FCPATH . 'uploads/umkm/' . $umkmLama['foto'])) {
                unlink(FCPATH . 'uploads/umkm/' . $umkmLama['foto']);
            }
        }

        $this->umkmModel->update($id, [
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'pemilik'    => $this->request->getPost('pemilik'),
            'produk'     => $this->request->getPost('produk'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'foto'       => $namaFoto,
            'lokasi'     => $this->request->getPost('lokasi'),
            'kontak'     => $this->request->getPost('kontak'),
        ]);

        return redirect()->to('/admin/umkm')->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $umkm = $this->umkmModel->find($id);
        
        if ($umkm['foto'] && file_exists(FCPATH . 'uploads/umkm/' . $umkm['foto'])) {
            unlink(FCPATH . 'uploads/umkm/' . $umkm['foto']);
        }
        
        $this->umkmModel->delete($id);
        return redirect()->to('/admin/umkm')->with('success', 'Data UMKM berhasil dihapus.');
    }
}