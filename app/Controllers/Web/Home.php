<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Models\ProfilDesaModel;
use App\Models\StatistikModel;
use App\Models\AparaturModel;
use App\Models\PotensiModel;
use App\Models\UmkmModel;
use App\Models\BeritaModel;

class Home extends BaseController
{
    public function index()
    {
        $settingModel = new SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $profilModel = new ProfilDesaModel();
        $profil = $profilModel->orderBy('id', 'DESC')->first();

        $statistikModel = new StatistikModel();
        $statistik = $statistikModel->orderBy('id', 'ASC')->findAll();

        // Kepala desa: dari tabel aparatur_desa, is_kades = 1
        $aparaturModel = new AparaturModel();
        $kades = $aparaturModel->where('is_kades', 1)->orderBy('urutan', 'ASC')->first();

        // Ambil seluruh aparatur untuk menampilkan struktur pemerintahan
        $aparatur = $aparaturModel->orderBy('urutan', 'ASC')->findAll();

        // Ambil potensi desa untuk ditampilkan di halaman beranda
        $potensiModel = new PotensiModel();
        $potensi = $potensiModel->orderBy('id', 'DESC')->findAll();

        // Ambil UMKM untuk ditampilkan di halaman beranda
        $umkmModel = new UmkmModel();
        $umkm = $umkmModel->orderBy('id', 'DESC')->findAll(6);

        // Ambil berita terbaru yang telah dipublikasikan untuk ditampilkan di halaman beranda
        $beritaModel = new BeritaModel();
        $builder = $beritaModel->builder();
        $builder->select('berita.*, kategori.nama_kategori as kategori_nama');
        $builder->join('kategori', 'kategori.id = berita.kategori_id', 'left');
        $builder->where('berita.status', 'publish');
        $builder->orderBy('berita.created_at', 'DESC');
        $berita = $builder->limit(4)->get()->getResultArray();

        // Render view frontend beranda, kirim settings, profil, statistik, kades, aparatur, potensi, umkm, dan berita
        return view('Web/home', [
            'settings' => $settings,
            'profil' => $profil,
            'statistik' => $statistik,
            'kades' => $kades,
            'aparatur' => $aparatur,
            'potensi' => $potensi,
            'umkm' => $umkm,
            'berita' => $berita,
        ]);
    }
}
