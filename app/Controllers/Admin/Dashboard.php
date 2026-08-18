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

        // Total pengunjung - gunakan akumulasi views dari berita yang dipublikasikan
        $builder = $beritaModel->builder();
        $row = $builder->where('status', 'publish')->selectSum('views')->get()->getRowArray();
        $totalPengunjung = (int) ($row['views'] ?? 0);

        // Data untuk grafik: ambil top 7 berita yang dipublikasikan berdasarkan jumlah views yang nyata
        $topBerita = $beritaModel->where('status', 'publish')->where('views >', 0)->orderBy('views', 'DESC')->limit(7)->findAll();

        // Berita terbaru
        $latestBerita = $beritaModel->where('status', 'publish')->orderBy('created_at', 'DESC')->limit(5)->findAll();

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