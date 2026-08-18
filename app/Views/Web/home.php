<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - Desa</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <!-- Tailwind (CDN fallback jika belum diinstal via npm) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Include Navbar (pass settings) -->
    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero -->
    <?= view('Layout/Hero', ['settings' => $settings ?? []]) ?>

    <!-- Profil Desa (reused layout) -->
    <?= view('Layout/Profil', ['profil' => $profil ?? [], 'settings' => $settings ?? [], 'statistik' => $statistik ?? []]) ?>

    <!-- Struktur Pemerintahan (Layout) -->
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