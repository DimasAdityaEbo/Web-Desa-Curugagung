<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Models\ProfilDesaModel;
use App\Models\StatistikModel;
use App\Models\AparaturModel;
use App\Models\PotensiModel;
use App\Models\UmkmModel;
use App\Models\GaleriModel;
use App\Models\WisataModel;
use App\Models\DokumenModel;
use App\Models\PengumumanModel;
use App\Models\AgendaModel;
use App\Models\ContactModel;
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

        // Kepala desa dan struktur pemerintahan dapat dibatasi berdasarkan periode yang dipilih
        $aparaturModel = new AparaturModel();
        $db = db_connect();
        $periodeFields = $db->getFieldNames('aparatur_desa');
        $hasPeriode = in_array('periode', $periodeFields, true);

        $selectedPeriode = trim((string) $this->request->getGet('periode'));
        $periodeList = [];

        if ($hasPeriode) {
            $periodeRows = $aparaturModel->select('periode')->distinct()->where('periode !=', '')->where('periode IS NOT NULL')->orderBy('periode', 'DESC')->findAll();
            foreach ($periodeRows as $row) {
                $label = trim((string) ($row['periode'] ?? ''));
                if ($label !== '') {
                    $periodeList[] = $label;
                }
            }

            if ($selectedPeriode === '' && !empty($periodeList)) {
                $selectedPeriode = $periodeList[0];
            }

            if ($selectedPeriode !== '') {
                $kades = $aparaturModel->where('is_kades', 1)->where('periode', $selectedPeriode)->orderBy('urutan', 'ASC')->first();
                $aparatur = $aparaturModel->where('periode', $selectedPeriode)->orderBy('urutan', 'ASC')->findAll();
            } else {
                $kades = $aparaturModel->where('is_kades', 1)->orderBy('urutan', 'ASC')->first();
                $aparatur = $aparaturModel->orderBy('urutan', 'ASC')->findAll();
            }
        } else {
            $selectedPeriode = null;
            $kades = $aparaturModel->where('is_kades', 1)->orderBy('urutan', 'ASC')->first();
            $aparatur = $aparaturModel->orderBy('urutan', 'ASC')->findAll();
        }

        // Ambil potensi desa untuk ditampilkan di halaman beranda
        $potensiModel = new PotensiModel();
        $potensi = $potensiModel->orderBy('id', 'DESC')->findAll();

        // Ambil UMKM untuk ditampilkan di halaman beranda
        $umkmModel = new UmkmModel();
        $umkm = $umkmModel->orderBy('id', 'DESC')->findAll(6);

        // Ambil wisata desa untuk ditampilkan di halaman beranda
        $wisataModel = new WisataModel();
        $wisata = $wisataModel->orderBy('id', 'DESC')->findAll(4);

        // Ambil galeri untuk ditampilkan di halaman beranda
        $galeriModel = new GaleriModel();
        $galeri = $galeriModel->orderBy('id', 'DESC')->findAll(8);

        // Ambil dokumen publik untuk ditampilkan di halaman beranda
        $dokumenModel = new DokumenModel();
        $dokumenBuilder = $dokumenModel->builder();
        $dokumenBuilder->select('dokumen_publik.*, kategori.nama_kategori as kategori_nama');
        $dokumenBuilder->join('kategori', 'kategori.id = dokumen_publik.kategori_id', 'left');
        $dokumenBuilder->orderBy('dokumen_publik.created_at', 'DESC');
        $dokumen = $dokumenBuilder->limit(6)->get()->getResultArray();

        // Ambil pengumuman aktif untuk ditampilkan di halaman beranda
        $pengumumanModel = new PengumumanModel();
        $pengumuman = $pengumumanModel->where('is_active', 1)->orderBy('created_at', 'DESC')->findAll(3);

        // Ambil agenda untuk ditampilkan di halaman beranda
        $agendaModel = new AgendaModel();
        $agenda = $agendaModel->orderBy('tgl_mulai', 'ASC')->findAll(6);

        // Ambil data kontak desa untuk ditampilkan di halaman beranda
        $contactModel = new ContactModel();
        $contact = $contactModel->orderBy('id', 'DESC')->first();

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
            'periode' => $selectedPeriode,
            'periode_list' => $periodeList,
            'potensi' => $potensi,
            'umkm' => $umkm,
            'wisata' => $wisata,
            'galeri' => $galeri,
            'dokumen' => $dokumen,
            'pengumuman' => $pengumuman,
            'agenda' => $agenda,
            'contact' => $contact,
            'berita' => $berita,
        ]);
    }
}
