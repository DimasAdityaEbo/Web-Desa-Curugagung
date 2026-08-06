<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DokumenModel;
use App\Models\KategoriModel;

class Dokumen extends BaseController
{
    protected $dokumenModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->dokumenModel = new DokumenModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('dokumen_publik');
        $builder->select('dokumen_publik.*, kategori.nama_kategori');
        $builder->join('kategori', 'kategori.id = dokumen_publik.kategori_id');
        $builder->orderBy('dokumen_publik.created_at', 'DESC');

        $data = [
            'title'    => 'Manajemen Dokumen Publik',
            'dokumen'  => $builder->get()->getResultArray()
        ];

        return view('admin/dokumen/index', $data);
    }

    public function new()
    {
        $data = [
            'title'    => 'Unggah Dokumen Publik',
            'kategori' => $this->kategoriModel->where('tipe', 'dokumen')->findAll()
        ];
        return view('admin/dokumen/new', $data);
    }

    public function create()
    {
        $filePdf = $this->request->getFile('file_pdf');
        $namaPdf = null;

        if ($filePdf && $filePdf->isValid() && ! $filePdf->hasMoved()) {
            $namaPdf = $filePdf->getRandomName();
            // Pindahkan file ke folder public/uploads/dokumen
            $filePdf->move(FCPATH . 'uploads/dokumen', $namaPdf);
        }

        $this->dokumenModel->insert([
            'judul'       => $this->request->getPost('judul'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'file_path'   => $namaPdf,
            'total_download' => 0,
        ]);

        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen publik berhasil diunggah.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'    => 'Edit Dokumen Publik',
            'dokumen'  => $this->dokumenModel->find($id),
            'kategori' => $this->kategoriModel->where('tipe', 'dokumen')->findAll()
        ];

        if (!$data['dokumen']) return redirect()->to('/admin/dokumen');

        return view('admin/dokumen/edit', $data);
    }

    public function update($id = null)
    {
        $dokumenLama = $this->dokumenModel->find($id);
        $filePdf = $this->request->getFile('file_pdf');
        $namaPdf = $dokumenLama['file_path'];

        if ($filePdf && $filePdf->isValid() && ! $filePdf->hasMoved()) {
            $namaPdf = $filePdf->getRandomName();
            $filePdf->move(FCPATH . 'uploads/dokumen', $namaPdf);

            if ($dokumenLama['file_path'] && file_exists(FCPATH . 'uploads/dokumen/' . $dokumenLama['file_path'])) {
                unlink(FCPATH . 'uploads/dokumen/' . $dokumenLama['file_path']);
            }
        }

        $this->dokumenModel->update($id, [
            'judul'       => $this->request->getPost('judul'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'file_path'   => $namaPdf,
        ]);

        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen publik berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $dokumen = $this->dokumenModel->find($id);
        
        if ($dokumen['file_path'] && file_exists(FCPATH . 'uploads/dokumen/' . $dokumen['file_path'])) {
            unlink(FCPATH . 'uploads/dokumen/' . $dokumen['file_path']);
        }
        
        $this->dokumenModel->delete($id);
        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen berhasil dihapus.');
    }
}