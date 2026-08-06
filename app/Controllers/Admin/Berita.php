<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BeritaModel;
use App\Models\KategoriModel;

class Berita extends BaseController
{
    protected $beritaModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        // Ambil data berita beserta relasi kategori
        $db = \Config\Database::connect();
        $builder = $db->table('berita');
        $builder->select('berita.*, kategori.nama_kategori, users.nama_lengkap as penulis');
        $builder->join('kategori', 'kategori.id = berita.kategori_id');
        $builder->join('users', 'users.id = berita.user_id');
        $builder->orderBy('berita.created_at', 'DESC');
        
        $data = [
            'title'  => 'Manajemen Berita & Artikel',
            'berita' => $builder->get()->getResultArray()
        ];

        return view('admin/berita/index', $data);
    }

    public function new()
    {
        $data = [
            'title'     => 'Tulis Berita Baru',
            'kategori'  => $this->kategoriModel->where('tipe', 'berita')->findAll()
        ];
        return view('admin/berita/new', $data);
    }

    public function create()
    {
        $fileThumb = $this->request->getFile('thumbnail');
        $namaThumb = null;

        if ($fileThumb && $fileThumb->isValid() && ! $fileThumb->hasMoved()) {
            $namaThumb = $fileThumb->getRandomName();
            $fileThumb->move(FCPATH . 'uploads/berita', $namaThumb);
        }

        $judul = $this->request->getPost('judul');
        
        $this->beritaModel->insert([
            'kategori_id' => $this->request->getPost('kategori_id'),
            'user_id'     => session('id'),
            'judul'       => $judul,
            'slug'        => url_title($judul, '-', true),
            'konten'      => $this->request->getPost('konten'),
            'thumbnail'   => $namaThumb,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil dipublikasikan/disimpan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'     => 'Edit Berita',
            'berita'    => $this->beritaModel->find($id),
            'kategori'  => $this->kategoriModel->where('tipe', 'berita')->findAll()
        ];

        if (!$data['berita']) return redirect()->to('/admin/berita');

        return view('admin/berita/edit', $data);
    }

    public function update($id = null)
    {
        $beritaLama = $this->beritaModel->find($id);
        $fileThumb = $this->request->getFile('thumbnail');
        $namaThumb = $beritaLama['thumbnail'];

        if ($fileThumb && $fileThumb->isValid() && ! $fileThumb->hasMoved()) {
            $namaThumb = $fileThumb->getRandomName();
            $fileThumb->move(FCPATH . 'uploads/berita', $namaThumb);

            if ($beritaLama['thumbnail'] && file_exists(FCPATH . 'uploads/berita/' . $beritaLama['thumbnail'])) {
                unlink(FCPATH . 'uploads/berita/' . $beritaLama['thumbnail']);
            }
        }

        $judul = $this->request->getPost('judul');

        $this->beritaModel->update($id, [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'judul'       => $judul,
            'slug'        => url_title($judul, '-', true),
            'konten'      => $this->request->getPost('konten'),
            'thumbnail'   => $namaThumb,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $berita = $this->beritaModel->find($id);
        
        if ($berita['thumbnail'] && file_exists(FCPATH . 'uploads/berita/' . $berita['thumbnail'])) {
            unlink(FCPATH . 'uploads/berita/' . $berita['thumbnail']);
        }
        
        $this->beritaModel->delete($id);
        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil dihapus.');
    }
}