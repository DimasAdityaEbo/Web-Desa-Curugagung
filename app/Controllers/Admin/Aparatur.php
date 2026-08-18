<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AparaturModel;

class Aparatur extends BaseController
{
    protected $aparaturModel;

    public function __construct()
    {
        $this->aparaturModel = new AparaturModel();
    }

    // Menampilkan daftar aparatur
    public function index()
    {
        $data = [
            'title'    => 'Manajemen Perangkat Desa',
            // Urutkan berdasarkan periode agar pengelompokan periode lebih jelas, lalu urutan tampil
            'aparatur' => $this->aparaturModel->orderBy('periode', 'DESC')->orderBy('urutan', 'ASC')->findAll()
        ];
        return view('admin/aparatur/index', $data);
    }

    // Menampilkan form tambah
    public function new()
    {
        $data = ['title' => 'Tambah Perangkat Desa'];
        return view('admin/aparatur/new', $data);
    }

    // Memproses data tambah
    public function create()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        // Proses upload jika ada file
        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            // Pindahkan ke folder public/uploads/aparatur
            $fileFoto->move(FCPATH . 'uploads/aparatur', $namaFoto);
        }

        $this->aparaturModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'jabatan'  => $this->request->getPost('jabatan'),
            'foto'     => $namaFoto,
            'sambutan' => $this->request->getPost('sambutan'), // Hanya relevan jika dicentang sebagai Kades
            'is_kades' => $this->request->getPost('is_kades') ? 1 : 0,
            'urutan'   => $this->request->getPost('urutan') ?: 99,
            'periode'  => trim((string) $this->request->getPost('periode')) ?: 'Periode Saat Ini',
        ]);

        return redirect()->to('/admin/aparatur')->with('success', 'Data perangkat desa berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id = null)
    {
        $data = [
            'title'    => 'Edit Perangkat Desa',
            'aparatur' => $this->aparaturModel->find($id)
        ];
        
        if (!$data['aparatur']) return redirect()->to('/admin/aparatur');

        return view('admin/aparatur/edit', $data);
    }

    // Memproses data edit
    public function update($id = null)
    {
        $aparaturLama = $this->aparaturModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $aparaturLama['foto'];

        // Jika upload foto baru
        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/aparatur', $namaFoto);
            
            // Hapus file foto lama jika ada
            if ($aparaturLama['foto'] && file_exists(FCPATH . 'uploads/aparatur/' . $aparaturLama['foto'])) {
                unlink(FCPATH . 'uploads/aparatur/' . $aparaturLama['foto']);
            }
        }

        $this->aparaturModel->update($id, [
            'nama'     => $this->request->getPost('nama'),
            'jabatan'  => $this->request->getPost('jabatan'),
            'foto'     => $namaFoto,
            'sambutan' => $this->request->getPost('sambutan'),
            'is_kades' => $this->request->getPost('is_kades') ? 1 : 0,
            'urutan'   => $this->request->getPost('urutan') ?: 99,
            'periode'  => trim((string) $this->request->getPost('periode')) ?: 'Periode Saat Ini',
        ]);

        return redirect()->to('/admin/aparatur')->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    // Menghapus data
    public function delete($id = null)
    {
        $aparatur = $this->aparaturModel->find($id);
        
        // Hapus file foto dari server
        if ($aparatur['foto'] && file_exists(FCPATH . 'uploads/aparatur/' . $aparatur['foto'])) {
            unlink(FCPATH . 'uploads/aparatur/' . $aparatur['foto']);
        }
        
        $this->aparaturModel->delete($id);
        return redirect()->to('/admin/aparatur')->with('success', 'Data berhasil dihapus.');
    }
}