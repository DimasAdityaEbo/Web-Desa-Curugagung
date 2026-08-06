<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AgendaModel;

class Agenda extends BaseController
{
    protected $agendaModel;

    public function __construct()
    {
        $this->agendaModel = new AgendaModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Manajemen Agenda Desa',
            'agenda' => $this->agendaModel->orderBy('tgl_mulai', 'DESC')->findAll()
        ];

        return view('admin/agenda/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Agenda Kegiatan'];
        return view('admin/agenda/new', $data);
    }

    public function create()
    {
        $namaKegiatan = $this->request->getPost('nama_kegiatan');

        $this->agendaModel->insert([
            'nama_kegiatan' => $namaKegiatan,
            'slug'          => url_title($namaKegiatan, '-', true),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'lokasi'        => $this->request->getPost('lokasi'),
            'tgl_mulai'     => $this->request->getPost('tgl_mulai'),
            'tgl_selesai'   => $this->request->getPost('tgl_selesai'),
        ]);

        return redirect()->to('/admin/agenda')->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'title'  => 'Edit Agenda Kegiatan',
            'agenda' => $this->agendaModel->find($id)
        ];

        if (!$data['agenda']) return redirect()->to('/admin/agenda');

        return view('admin/agenda/edit', $data);
    }

    public function update($id = null)
    {
        $namaKegiatan = $this->request->getPost('nama_kegiatan');

        $this->agendaModel->update($id, [
            'nama_kegiatan' => $namaKegiatan,
            'slug'          => url_title($namaKegiatan, '-', true),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'lokasi'        => $this->request->getPost('lokasi'),
            'tgl_mulai'     => $this->request->getPost('tgl_mulai'),
            'tgl_selesai'   => $this->request->getPost('tgl_selesai'),
        ]);

        return redirect()->to('/admin/agenda')->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->agendaModel->delete($id);
        return redirect()->to('/admin/agenda')->with('success', 'Agenda kegiatan berhasil dihapus.');
    }
}