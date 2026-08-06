<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PotensiModel;

class Potensi extends BaseController
{
    protected $potensiModel;

    public function __construct()
    {
        $this->potensiModel = new PotensiModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Manajemen Potensi Desa',
            'potensi' => $this->potensiModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('admin/potensi/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Potensi Desa'];
        return view('admin/potensi/new', $data);
    }

    public function create()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/potensi', $namaFoto);
        }

        $this->potensiModel->insert([
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto'      => $namaFoto,
        ]);

        return redirect()->to('/admin/potensi')->with('success', 'Data potensi desa berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'   => 'Edit Potensi Desa',
            'potensi' => $this->potensiModel->find($id)
        ];

        if (!$data['potensi']) return redirect()->to('/admin/potensi');

        return view('admin/potensi/edit', $data);
    }

    public function update($id = null)
    {
        $potensiLama = $this->potensiModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $potensiLama['foto'];

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/potensi', $namaFoto);

            if ($potensiLama['foto'] && file_exists(FCPATH . 'uploads/potensi/' . $potensiLama['foto'])) {
                unlink(FCPATH . 'uploads/potensi/' . $potensiLama['foto']);
            }
        }

        $this->potensiModel->update($id, [
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto'      => $namaFoto,
        ]);

        return redirect()->to('/admin/potensi')->with('success', 'Data potensi desa berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $potensi = $this->potensiModel->find($id);
        
        if ($potensi['foto'] && file_exists(FCPATH . 'uploads/potensi/' . $potensi['foto'])) {
            unlink(FCPATH . 'uploads/potensi/' . $potensi['foto']);
        }
        
        $this->potensiModel->delete($id);
        return redirect()->to('/admin/potensi')->with('success', 'Data potensi desa berhasil dihapus.');
    }
}
