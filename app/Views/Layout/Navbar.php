<nav id="main-nav" class="fixed w-full top-0 z-50 bg-transparent transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Bagian Logo -->
            <a href="<?= base_url('home') ?>" class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
                <div class="flex flex-col justify-center">
                    <span class="nav-brand font-extrabold text-lg md:text-xl text-white tracking-tight leading-none"><?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden xl:flex xl:items-center xl:space-x-1 lg:space-x-2">
                <a href="<?= base_url('home') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Beranda</a>
                <a href="<?= base_url() ?>#profil" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Profil</a>
                <a href="<?= base_url() ?>#pemerintahan" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Pemerintahan</a>
                <a href="<?= base_url('potensi') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Potensi</a>
                <a href="<?= base_url('wisata') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Wisata</a>
                <a href="<?= base_url('umkm') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">UMKM</a>
                <a href="<?= base_url() ?>#berita" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Berita</a>
                <a href="<?= base_url() ?>#galeri" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Galeri</a>
                <a href="<?= base_url() ?>#dokumen" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Dokumen</a>
                <a href="<?= base_url('pengumuman') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Pengumuman</a>
                <a href="<?= base_url('agenda') ?>" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Agenda</a>
                <a href="<?= base_url() ?>#kontak" class="nav-link text-white hover:text-teal-300 px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Kontak</a>
            </div>

            <!-- Tombol Hamburger Menu (Mobile & Tablet) -->
            <div class="flex items-center xl:hidden">
                <button type="button" id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-xl text-white hover:text-teal-200 focus:outline-none" aria-expanded="false">
                    <span class="sr-only">Buka menu utama</span>
                    <svg class="block h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Dropdown Mobile -->
    <div class="xl:hidden hidden border-t border-slate-100 bg-white/95 backdrop-blur-md shadow-2xl absolute w-full left-0 right-0" id="mobile-menu">
        <div class="px-4 pt-3 pb-6 space-y-1.5 max-h-[75vh] overflow-y-auto font-semibold text-sm">
            <a href="<?= base_url('home') ?>" class="bg-teal-50 text-teal-900 block px-4 py-2.5 rounded-xl font-bold">Beranda</a>
            <a href="<?= base_url() ?>#profil" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Profil</a>
            <a href="<?= base_url() ?>#pemerintahan" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Pemerintahan</a>
            <a href="<?= base_url('potensi') ?>" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Potensi Desa</a>
            <a href="<?= base_url('wisata') ?>" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Wisata Desa</a>
            <a href="<?= base_url('umkm') ?>" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">UMKM</a>
            <a href="<?= base_url() ?>#berita" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Berita</a>
            <a href="<?= base_url() ?>#galeri" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Galeri</a>
            <a href="<?= base_url() ?>#dokumen" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Dokumen</a>
            <a href="<?= base_url('pengumuman') ?>" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Pengumuman</a>
            <a href="<?= base_url('agenda') ?>" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Agenda</a>
            <a href="<?= base_url() ?>#kontak" class="text-slate-700 hover:text-teal-600 hover:bg-slate-50 block px-4 py-2.5 rounded-xl">Kontak</a>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const nav = document.getElementById('main-nav');
        const links = nav ? nav.querySelectorAll('.nav-link') : [];
        const brand = nav ? nav.querySelector('.nav-brand') : null;

        if (btn) {
            btn.addEventListener('click', () => {
                if (menu) menu.classList.toggle('hidden');
            });
        }

        function onScroll() {
            const threshold = 60;
            if (window.scrollY > threshold) {
                nav.classList.add('bg-white/95','backdrop-blur-md','shadow-md');
                nav.classList.remove('bg-transparent');
                links.forEach(l => { l.classList.remove('text-white'); l.classList.add('text-slate-700'); });
                if (brand) { brand.classList.remove('text-white'); brand.classList.add('text-blue-900'); }
                if (btn) { btn.classList.remove('text-white'); btn.classList.add('text-slate-700'); }
            } else {
                nav.classList.remove('bg-white/95','backdrop-blur-md','shadow-md');
                nav.classList.add('bg-transparent');
                links.forEach(l => { l.classList.add('text-white'); l.classList.remove('text-slate-700'); });
                if (brand) { brand.classList.add('text-white'); brand.classList.remove('text-blue-900'); }
                if (btn) { btn.classList.add('text-white'); btn.classList.remove('text-slate-700'); }
            }
        }

        onScroll();
        window.addEventListener('scroll', onScroll);
    });
</script>
