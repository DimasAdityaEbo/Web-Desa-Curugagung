<!-- Hero Section -->
<section class="relative overflow-hidden min-h-screen flex items-center justify-center pt-20">
    <!-- Banner Latar Belakang dengan Multi-Layer Overlay -->
    <div class="absolute inset-0 z-0">
        <?php $heroImage = !empty($settings['banner_desa']) ? base_url($settings['banner_desa']) : 'https://images.unsplash.com/photo-1596487600858-69df5d688863?q=80&w=2070&auto=format&fit=crop'; ?>
        <img src="<?= esc($heroImage) ?>" alt="Banner Desa" class="w-full h-full object-cover transform scale-105 transition-transform duration-1000">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/40"></div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-24 text-center text-white flex flex-col items-center">
        <!-- Floating Pill Badge -->
        <div class="inline-flex items-center px-4 py-2 rounded-full text-xs md:text-sm font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 backdrop-blur-md mb-6 shadow-lg">
            <i class="fas fa-landmark mr-2.5 text-teal-400"></i> Website Resmi Pemerintahan Desa Curugagung
        </div>
        
        <h1 class="font-extrabold text-4xl sm:text-5xl md:text-6xl lg:text-7xl tracking-tight leading-tight mb-6 max-w-4xl drop-shadow-lg">
            Selamat Datang di <br class="hidden sm:inline" />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 via-green-300 to-emerald-400">
                <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?>
            </span>
        </h1>
        
        <?php if (!empty($settings['motto_desa'])): ?>
            <p class="text-lg sm:text-xl md:text-2xl font-medium text-slate-200 max-w-2xl mb-10 leading-relaxed drop-shadow-md">
                "<?= esc($settings['motto_desa']) ?>"
            </p>
        <?php else: ?>
            <p class="text-lg sm:text-xl md:text-2xl font-medium text-slate-200 max-w-2xl mb-10 leading-relaxed drop-shadow-md">
                Mewujudkan desa yang mandiri, maju, dan sejahtera dengan pelayanan bermartabat bagi seluruh warga.
            </p>
        <?php endif; ?>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
            <a href="#potensi" class="inline-flex items-center justify-center bg-gradient-to-r from-teal-500 to-emerald-600 hover:from-teal-600 hover:to-emerald-700 text-white font-bold py-4 px-8 rounded-full shadow-xl hover:shadow-teal-500/30 transform hover:-translate-y-0.5 transition-all duration-300 text-base">
                Jelajahi Potensi Desa
                <svg class="w-5 h-5 ml-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="#profil" class="inline-flex items-center justify-center bg-white/10 hover:bg-white/20 text-white font-semibold py-4 px-8 rounded-full border border-white/30 backdrop-blur-md transition-all duration-300 text-base">
                <i class="fas fa-info-circle mr-2 text-teal-300"></i> Tentang Kami
            </a>
        </div>
    </div>

    <!-- Decorative Bottom Wave -->
    <div class="absolute bottom-0 left-0 right-0 z-10 pointer-events-none">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f8fafc"/>
        </svg>
    </div>
</section>