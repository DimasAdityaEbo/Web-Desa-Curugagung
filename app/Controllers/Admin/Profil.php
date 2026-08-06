<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfilDesaModel;

class Profil extends BaseController
{
    protected $profilModel;

    public function __construct()
    {
        $this->profilModel = new ProfilDesaModel();
    }

    public function index()
    {
        // Ambil data profil baris pertama (ID 1)
        $profil = $this->profilModel->find(1);

        // Jika data belum ada di database sama sekali, kita buat kerangka kosong
        if (!$profil) {
            $profil = [
                'id'              => 1,
                'sejarah'         => '',
                'visi'            => '',
                'misi'            => '',
                'tujuan'          => '',
                'letak_geografis' => ''
            ];
            $this->profilModel->insert($profil);
        }

        $data = [
            'title'  => 'Manajemen Profil Desa',
            'profil' => $profil
        ];
        
        return view('admin/profil', $data);
    }

    public function update()
    {
        $data = [
            'id'              => 1, // Selalu update ID 1
            'sejarah'         => $this->request->getPost('sejarah'),
            'visi'            => $this->request->getPost('visi'),
            'misi'            => $this->request->getPost('misi'),
            'tujuan'          => $this->request->getPost('tujuan'),
            'letak_geografis' => $this->request->getPost('letak_geografis'),
            'updated_at'      => date('Y-m-d H:i:s')
        ];

        // Simpan perubahan ke database
        $this->profilModel->save($data);

        // Buat notifikasi sukses
        session()->setFlashdata('success', 'Data Profil Desa berhasil diperbarui!');
        
        return redirect()->to('/admin/profil');
    }
}