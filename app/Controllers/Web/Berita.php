<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\BeritaModel;

class Berita extends BaseController
{
    public function detail($slug = null)
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $beritaModel = new BeritaModel();
        $builder = $beritaModel->builder();
        $builder->select('berita.*, kategori.nama_kategori as kategori_nama, users.nama_lengkap as penulis');
        $builder->join('kategori', 'kategori.id = berita.kategori_id', 'left');
        $builder->join('users', 'users.id = berita.user_id', 'left');
        $builder->where('berita.slug', $slug);
        $builder->where('berita.status', 'publish');

        $berita = $builder->get()->getRowArray();
        if (!$berita) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Berita tidak ditemukan.');
        }

        return view('Web/berita_detail', [
            'settings' => $settings,
            'berita' => $berita,
        ]);
    }
}
