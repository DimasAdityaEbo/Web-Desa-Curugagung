<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use App\Models\KategoriModel;

class Galeri extends BaseController
{
    protected $galeriModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('galeri');
        $builder->select('galeri.*, kategori.nama_kategori');
        $builder->join('kategori', 'kategori.id = galeri.kategori_id', 'left');
        $builder->orderBy('galeri.created_at', 'DESC');

        $data = [
            'title'  => 'Manajemen Galeri Desa',
            'galeri' => $builder->get()->getResultArray()
        ];

        return view('admin/galeri/index', $data);
    }

    public function new()
    {
        $data = [
            'title'    => 'Tambah Media Galeri',
            'kategori' => $this->kategoriModel->where('tipe', 'galeri')->findAll()
        ];
        return view('admin/galeri/new', $data);
    }

    public function create()
    {
        $tipe = $this->request->getPost('tipe');
        $filePath = '';

        if ($tipe == 'foto') {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
                $filePath = $fileFoto->getRandomName();
                $fileFoto->move(FCPATH . 'uploads/galeri', $filePath);
            }
        } else {
            // Jika tipe video, simpan link/url YouTube yang diinput
            $filePath = $this->request->getPost('link_video');
        }

        $this->galeriModel->insert([
            'judul'       => $this->request->getPost('judul'),
            'tipe'        => $tipe,
            'file_path'   => $filePath,
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Media galeri berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'    => 'Edit Media Galeri',
            'galeri'   => $this->galeriModel->find($id),
            'kategori' => $this->kategoriModel->where('tipe', 'galeri')->findAll()
        ];

        if (!$data['galeri']) return redirect()->to('/admin/galeri');

        return view('admin/galeri/edit', $data);
    }

    public function update($id = null)
    {
        $galeriLama = $this->galeriModel->find($id);
        $tipe = $this->request->getPost('tipe');
        $filePath = $galeriLama['file_path'];

        if ($tipe == 'foto') {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
                $filePath = $fileFoto->getRandomName();
                $fileFoto->move(FCPATH . 'uploads/galeri', $filePath);

                if ($galeriLama['tipe'] == 'foto' && $galeriLama['file_path'] && file_exists(FCPATH . 'uploads/galeri/' . $galeriLama['file_path'])) {
                    unlink(FCPATH . 'uploads/galeri/' . $galeriLama['file_path']);
                }
            }
        } else {
            $filePath = $this->request->getPost('link_video');
        }

        $this->galeriModel->update($id, [
            'judul'       => $this->request->getPost('judul'),
            'tipe'        => $tipe,
            'file_path'   => $filePath,
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Media galeri berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $galeri = $this->galeriModel->find($id);
        
        if ($galeri['tipe'] == 'foto' && $galeri['file_path'] && file_exists(FCPATH . 'uploads/galeri/' . $galeri['file_path'])) {
            unlink(FCPATH . 'uploads/galeri/' . $galeri['file_path']);
        }
        
        $this->galeriModel->delete($id);
        return redirect()->to('/admin/galeri')->with('success', 'Media galeri berhasil dihapus.');
    }
}