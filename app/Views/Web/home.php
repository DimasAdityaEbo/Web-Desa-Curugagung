<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?> - Website Resmi Pemerintah Desa</title>
    <meta name="description" content="<?= esc($settings['motto_desa'] ?? 'Website resmi Pemerintah Desa Curugagung. Pusat informasi, layanan publik, berita, potensi, wisata, dan UMKM desa.') ?>">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 selection:bg-teal-500 selection:text-white">

    <!-- Include Navbar -->
    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero -->
    <?= view('Layout/Hero', ['settings' => $settings ?? []]) ?>

    <!-- Profil Desa -->
    <?= view('Layout/Profil', ['profil' => $profil ?? [], 'settings' => $settings ?? [], 'statistik' => $statistik ?? [], 'kades' => $kades ?? []]) ?>

    <!-- Struktur Pemerintahan -->
    <?= view('Layout/Struktur', ['settings' => $settings ?? [], 'aparatur' => $aparatur ?? [], 'periode' => $periode ?? null, 'periode_list' => $periode_list ?? []]) ?>

    <!-- Potensi Desa -->
    <?= view('Layout/Potensidesa', ['settings' => $settings ?? [], 'potensi' => $potensi ?? []]) ?>

    <!-- Wisata Desa -->
    <?= view('Layout/Wisata', ['settings' => $settings ?? [], 'wisata' => $wisata ?? []]) ?>

    <!-- UMKM Desa -->
    <?= view('Layout/UMKM', ['settings' => $settings ?? [], 'umkm' => $umkm ?? []]) ?>

     <!-- Berita Desa -->
    <?= view('Layout/Berita', ['settings' => $settings ?? [], 'berita' => $berita ?? []]) ?>

    <!-- Galeri Desa -->
    <?= view('Layout/Galeri', ['settings' => $settings ?? [], 'galeri' => $galeri ?? []]) ?>

    <!-- Dokumen Desa -->
    <?= view('Layout/Dokumen', ['settings' => $settings ?? [], 'dokumen' => $dokumen ?? []]) ?>

    <!-- Pengumuman Desa -->
    <?= view('Layout/Pengumuman', ['settings' => $settings ?? [], 'pengumuman' => $pengumuman ?? []]) ?>

    <!-- Agenda Desa -->
    <?= view('Layout/Agenda', ['settings' => $settings ?? [], 'agenda' => $agenda ?? []]) ?>

    <!-- Kontak Desa -->
    <?= view('Layout/Kontak', ['settings' => $settings ?? [], 'contact' => $contact ?? []]) ?>

    <!-- Footer Desa -->
    <?= view('Layout/Footer', ['settings' => $settings ?? [], 'contact' => $contact ?? []]) ?>
</body>
</html>