<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BeritaModel;
use App\Models\UmkmModel;
use App\Models\WisataModel;
use App\Models\GaleriModel;
use App\Models\DokumenModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $beritaModel = new BeritaModel();
        $umkmModel = new UmkmModel();
        $wisataModel = new WisataModel();
        $galeriModel = new GaleriModel();
        $dokumenModel = new DokumenModel();

        // Hitungan dasar
        $totalBerita = $beritaModel->countAllResults();
        $totalUmkm = $umkmModel->countAllResults();
        $totalWisata = $wisataModel->countAllResults();
        $totalGaleri = $galeriModel->countAllResults();
        $totalDokumen = $dokumenModel->countAllResults();

        // Total pengunjung - gunakan akumulasi views dari berita sebagai proxy
        $builder = $beritaModel->builder();
        $row = $builder->selectSum('views')->get()->getRowArray();
        $totalPengunjung = $row['views'] ?? 0;

        // Data untuk grafik: ambil top 7 berita berdasarkan views
        $topBerita = $beritaModel->orderBy('views', 'DESC')->limit(7)->findAll();

        // Berita terbaru
        $latestBerita = $beritaModel->orderBy('created_at', 'DESC')->limit(5)->findAll();

        $data = [
            'title' => 'Dashboard Utama | Admin CMS',
            'totalBerita' => $totalBerita,
            'totalUmkm' => $totalUmkm,
            'totalWisata' => $totalWisata,
            'totalGaleri' => $totalGaleri,
            'totalDokumen' => $totalDokumen,
            'totalPengunjung' => $totalPengunjung,
            'topBerita' => $topBerita,
            'latestBerita' => $latestBerita
        ];

        return view('admin/dashboard', $data);
    }
}