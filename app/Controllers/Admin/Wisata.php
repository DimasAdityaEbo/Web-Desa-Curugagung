<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WisataModel;

class Wisata extends BaseController
{
    protected $wisataModel;

    public function __construct()
    {
        $this->wisataModel = new WisataModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Manajemen Destinasi Wisata',
            'wisata' => $this->wisataModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('admin/wisata/index', $data);
    }

    public function detail($id = null)
    {
        $wisata = $this->wisataModel->find($id);

        // Jika data tidak ditemukan, lemparkan error 404
        if (!$wisata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Destinasi wisata tidak ditemukan.");
        }

        $data = [
            'title'  => $wisata['nama_wisata'] . ' - Wisata Desa',
            'item'   => $wisata,
            'placeholderImage' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2070&auto=format&fit=crop'
        ];

        return view('web/detail_wisata', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Destinasi Wisata'];
        return view('admin/wisata/new', $data);
    }

    public function create()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/wisata', $namaFoto);
        }

        $this->wisataModel->insert([
            'nama_wisata' => $this->request->getPost('nama_wisata'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $namaFoto,
            'jam_buka'    => $this->request->getPost('jam_buka'),
            'harga_tiket' => $this->request->getPost('harga_tiket'),
            'link_gmaps'  => $this->request->getPost('link_gmaps'),
        ]);

        return redirect()->to('/admin/wisata')->with('success', 'Destinasi wisata berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'  => 'Edit Destinasi Wisata',
            'wisata' => $this->wisataModel->find($id)
        ];

        if (!$data['wisata']) return redirect()->to('/admin/wisata');

        return view('admin/wisata/edit', $data);
    }

    public function update($id = null)
    {
        $wisataLama = $this->wisataModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $wisataLama['foto'];

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/wisata', $namaFoto);

            if ($wisataLama['foto'] && file_exists(FCPATH . 'uploads/wisata/' . $wisataLama['foto'])) {
                unlink(FCPATH . 'uploads/wisata/' . $wisataLama['foto']);
            }
        }

        $this->wisataModel->update($id, [
            'nama_wisata' => $this->request->getPost('nama_wisata'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $namaFoto,
            'jam_buka'    => $this->request->getPost('jam_buka'),
            'harga_tiket' => $this->request->getPost('harga_tiket'),
            'link_gmaps'  => $this->request->getPost('link_gmaps'),
        ]);

        return redirect()->to('/admin/wisata')->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $wisata = $this->wisataModel->find($id);
        
        if ($wisata['foto'] && file_exists(FCPATH . 'uploads/wisata/' . $wisata['foto'])) {
            unlink(FCPATH . 'uploads/wisata/' . $wisata['foto']);
        }
        
        $this->wisataModel->delete($id);
        return redirect()->to('/admin/wisata')->with('success', 'Destinasi wisata berhasil dihapus.');
    }
}