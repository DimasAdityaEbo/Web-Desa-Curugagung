<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin CMS Desa' ?></title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js untuk interaksi UI -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800" x-data="{ sidebarOpen: true }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-0 -translate-x-full'" class="bg-gray-900 text-white transition-all duration-300 flex flex-col h-screen fixed md:relative z-40">
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 bg-gray-950 border-b border-gray-800 px-4">
                <span class="text-xl font-bold tracking-wider truncate">DESA CURUGAGUNG</span>
            </div>

            <!-- Menu Navigation -->
            <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase mt-4 mb-2">Utama</p>
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-3 py-2 text-sm font-medium rounded-md <?= url_is('admin/dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?>">
                    <i class="fas fa-home w-6"></i> Dashboard
                </a>

                <p class="px-3 text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">Master Data</p>
                <a href="<?= base_url('admin/profil') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-landmark w-6"></i> Profil Desa
                </a>
                <a href="<?= base_url('admin/aparatur') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-users w-6"></i> Perangkat Desa
                </a>
                <a href="<?= base_url('admin/statistik') ?>" class="flex items-center px-3 py-2 text-sm font-medium <?= url_is('admin/statistik*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?> rounded-md">
                    <i class="fas fa-chart-bar w-6"></i> Statistik Desa
                </a>

                <p class="px-3 text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">Publikasi & Konten</p>
                <a href="<?= base_url('admin/berita') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-newspaper w-6"></i> Berita & Artikel
                </a>
                <a href="<?= base_url('admin/kategori') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-tags w-6"></i> Kategori Berita
                </a>
                <a href="<?= base_url('admin/pengumuman') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-bullhorn w-6"></i> Pengumuman
                </a>
                <a href="<?= base_url('admin/agenda') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-calendar-alt w-6"></i> Agenda Kegiatan
                </a>
                <a href="<?= base_url('admin/dokumen') ?>" class="flex items-center px-3 py-2 text-sm font-medium <?= url_is('admin/dokumen*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?> rounded-md">
                    <i class="fas fa-file-pdf w-6"></i> Dokumen Publik
                </a>
                <a href="<?= base_url('admin/galeri') ?>" class="flex items-center px-3 py-2 text-sm font-medium <?= url_is('admin/galeri*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?> rounded-md">
                    <i class="fas fa-images w-6"></i> Galeri Desa
                </a>

                <p class="px-3 text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">Potensi & Promosi</p>
                <a href="<?= base_url('admin/potensi') ?>" class="flex items-center px-3 py-2 text-sm font-medium <?= url_is('admin/potensi*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?> rounded-md">
                    <i class="fas fa-seedling w-6"></i> Potensi Desa
                </a>
                <a href="<?= base_url('admin/umkm') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-store w-6"></i> UMKM
                </a>
                <a href="<?= base_url('admin/wisata') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-map-marked-alt w-6"></i> Wisata
                </a>

                <p class="px-3 text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">Sistem</p>
                <a href="<?= base_url('admin/account') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-user-cog w-6"></i> Profil Admin
                </a>
                <a href="<?= base_url('admin/contact') ?>" class="flex items-center px-3 py-2 text-sm font-medium <?= url_is('admin/contact*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?> rounded-md">
                    <i class="fas fa-address-book w-6"></i> Kontak Desa
                </a>
                <a href="<?= base_url('admin/settings') ?>" class="flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-cog w-6"></i> Pengaturan Web
                </a>
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col w-full">
            <!-- Topbar Header -->
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-4 z-50">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">Halo, <?= session('nama_lengkap') ?></span>
                    <a href="<?= base_url('logout') ?>" class="text-sm font-medium text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt mr-1"></i>Keluar
                    </a>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Render Section Konten Spesifik -->
                <?= $this->renderSection('content') ?>
            </main>
        </div>

    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Flash messages from server
    var flashSuccess = <?= json_encode(session()->getFlashdata('success')) ?>;
    var flashError = <?= json_encode(session()->getFlashdata('error')) ?>;
    var flashErrors = <?= json_encode(session()->getFlashdata('errors')) ?>;

    if (flashSuccess) {
        Swal.fire({ icon: 'success', title: 'Sukses', text: flashSuccess });
    }

    if (flashError) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: flashError });
    }

    if (flashErrors && Array.isArray(flashErrors)) {
        var html = '<ul style="text-align:left; margin:0; padding-left:1.25rem">';
        flashErrors.forEach(function(i){ html += '<li>'+i+'</li>'; });
        html += '</ul>';
        Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', html: html });
    }

    // Intercept delete forms with class 'swal-delete'
    document.querySelectorAll('form.swal-delete').forEach(function(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            var msg = form.dataset.message || 'Yakin ingin menghapus data ini?';
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(function(result){
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
</body>
</html>