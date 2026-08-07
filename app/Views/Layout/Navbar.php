<!-- Tambahkan script ini di tag <head> jika belum menggunakan instalasi npm Tailwind -->
<!-- <script src="https://cdn.tailwindcss.com"></script> -->

<nav id="main-nav" class="fixed w-full top-0 z-50 bg-transparent transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Bagian Logo -->
            <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
                <!-- Ganti src dengan path logo desa Anda -->
                <div class="flex flex-col justify-center">
                    <span class="nav-brand font-bold text-lg md:text-xl text-white tracking-tight leading-none"><?= esc($settings['nama_desa'] ?? 'Pemerintah Desa') ?></span>
                </div>
            </div>

            <!-- Menu Desktop (Tampil di layar besar/XL karena jumlah item banyak) -->
            <div class="hidden xl:flex xl:items-center xl:space-x-1 lg:space-x-3">
                <a href="<?= base_url('home') ?>" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-semibold transition-colors duration-200">Beranda</a>
                <a href="#profil" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Profil</a>
                <a href="#pemerintahan" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Pemerintahan</a>
                <a href="#potensi" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Potensi Desa</a>
                <a href="#wisata" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Wisata</a>
                <a href="#umkm" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">UMKM</a>
                <a href="#berita" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Berita</a>
                <a href="#galeri" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Galeri</a>
                <a href="#dokumen" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Dokumen</a>
                <a href="#pengumuman" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Pengumuman</a>
                <a href="#agenda" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Agenda</a>
                <a href="#kontak" class="nav-link text-white hover:text-green-300 hover:bg-transparent px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">Kontak</a>
            </div>

            <!-- Tombol Hamburger Menu (Mobile & Tablet) -->
            <div class="flex items-center xl:hidden">
                <button type="button" id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-blue-200 hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-800" aria-expanded="false">
                    <span class="sr-only">Buka menu utama</span>
                    <!-- Icon Hamburger -->
                    <svg class="block h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Dropdown Mobile -->
    <div class="xl:hidden hidden border-t border-gray-100 bg-white shadow-lg absolute w-full" id="mobile-menu">
        <div class="px-4 pt-2 pb-6 space-y-1 max-h-[70vh] overflow-y-auto">
            <a href="<?= base_url('home') ?>" class="bg-blue-50 text-blue-900 block px-3 py-2 rounded-md text-base font-semibold">Beranda</a>
            <a href="#profil" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Profil</a>
            <a href="#pemerintahan" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Pemerintahan</a>
            <a href="#berita" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Berita</a>
            <a href="#potensi" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Potensi Desa</a>
            <a href="#umkm" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">UMKM</a>
            <a href="#wisata" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Wisata</a>
            <a href="#galeri" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Galeri</a>
            <a href="#dokumen" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Dokumen</a>
            <a href="#pengumuman" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Pengumuman</a>
            <a href="#agenda" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Agenda</a>
            <a href="#kontak" class="text-gray-700 hover:text-green-600 hover:bg-gray-50 block px-3 py-2 rounded-md text-base font-medium">Kontak</a>
        </div>
    </div>
</nav>

<!-- Script interaksi untuk menu mobile and scroll behavior -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const nav = document.getElementById('main-nav');
        const links = nav ? nav.querySelectorAll('.nav-link') : [];
        const brand = nav ? nav.querySelector('.nav-brand') : null;
        const cta = nav ? nav.querySelector('.nav-cta') : null;

        // Mobile toggle
        if (btn) {
            btn.addEventListener('click', () => {
                if (menu) menu.classList.toggle('hidden');
            });
        }

        // Scroll behavior: make navbar background visible after scrolling past threshold
        function onScroll() {
            const threshold = 80; // px
            if (window.scrollY > threshold) {
                nav.classList.add('bg-white','shadow-md','border-t-4','border-blue-800');
                nav.classList.remove('bg-transparent');
                links.forEach(l => { l.classList.remove('text-white'); l.classList.add('text-gray-700'); });
                if (brand) { brand.classList.remove('text-white'); brand.classList.add('text-blue-900'); }
                if (btn) { btn.classList.remove('text-white'); btn.classList.add('text-gray-500'); }
            } else {
                nav.classList.remove('bg-white','shadow-md','border-t-4','border-blue-800');
                nav.classList.add('bg-transparent');
                links.forEach(l => { l.classList.add('text-white'); l.classList.remove('text-gray-700'); });
                if (brand) { brand.classList.add('text-white'); brand.classList.remove('text-blue-900'); }
                if (btn) { btn.classList.add('text-white'); btn.classList.remove('text-gray-500'); }
            }
        }

        onScroll();
        window.addEventListener('scroll', onScroll);
    });
</script>
