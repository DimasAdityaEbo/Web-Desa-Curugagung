<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($wisata['nama_wisata'] ?? 'Detail Wisata') ?> - Wisata Desa <?= esc($settings['nama_desa'] ?? 'Curugagung') ?></title>
    <meta name="description" content="<?= esc(mb_strimwidth(strip_tags($wisata['deskripsi'] ?? ''), 0, 160, '...')) ?>">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        /* Hero image parallax-like effect */
        .hero-detail {
            position: relative;
            overflow: hidden;
        }
        .hero-detail::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.5) 40%, rgba(15, 23, 42, 0.2) 100%);
        }
        .hero-detail img {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hero-detail:hover img {
            transform: scale(1.03);
        }

        /* Info cards hover */
        .info-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px -8px rgba(0, 0, 0, 0.12);
        }

        /* Recommendation card */
        .reco-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reco-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
        }
        .reco-card:hover .reco-img {
            transform: scale(1.1);
        }
        .reco-img {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Prose styling */
        .wisata-content p { margin-bottom: 1rem; line-height: 1.8; }
        .wisata-content h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #1e3a5f; }
        .wisata-content h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; color: #1e3a5f; }
        .wisata-content ul, .wisata-content ol { margin-left: 1.5rem; margin-bottom: 1rem; }
        .wisata-content li { margin-bottom: 0.5rem; }
        .wisata-content img { border-radius: 1rem; margin: 1.5rem 0; }

        /* Pulse animation for map button */
        @keyframes gentle-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(20, 184, 166, 0.4); }
            50% { box-shadow: 0 0 0 10px rgba(20, 184, 166, 0); }
        }
        .btn-maps { animation: gentle-pulse 3s ease-in-out infinite; }

        /* Fade in animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Image Section -->
    <section class="hero-detail h-[50vh] md:h-[60vh] lg:h-[70vh] relative">
        <img
            src="<?= esc($wisata['foto'] ? base_url('uploads/wisata/' . $wisata['foto']) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2070&auto=format&fit=crop') ?>"
            alt="<?= esc($wisata['nama_wisata'] ?? 'Wisata Desa') ?>"
            class="w-full h-full object-cover"
        >
        <!-- Content overlay -->
        <div class="absolute inset-0 z-10 flex flex-col justify-end">
            <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 md:pb-16">
                <!-- Breadcrumb -->
                <nav class="mb-6 animate-fade-in-up">
                    <a href="<?= base_url('/') ?>#wisata" class="inline-flex items-center text-sm font-medium text-white/70 hover:text-white transition-colors backdrop-blur-sm bg-white/10 px-4 py-2 rounded-full border border-white/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Beranda
                    </a>
                </nav>

                <!-- Title area -->
                <div class="animate-fade-in-up delay-100">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-500/30 text-teal-200 border border-teal-400/30 mb-4">
                        <i class="fas fa-mountain mr-2"></i> Wisata Desa
                    </span>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                        <?= esc($wisata['nama_wisata'] ?? 'Wisata Desa') ?>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 pb-20">

        <!-- Quick Info Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-10 animate-fade-in-up delay-200">
            <!-- Jam Buka -->
            <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center flex-shrink-0 shadow-md">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Jam Buka</p>
                    <p class="text-base font-semibold text-blue-900"><?= esc($wisata['jam_buka'] ?? 'Informasi belum tersedia') ?></p>
                </div>
            </div>

            <!-- Harga Tiket -->
            <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center flex-shrink-0 shadow-md">
                    <i class="fas fa-ticket-alt text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Harga Tiket</p>
                    <p class="text-base font-semibold text-blue-900"><?= esc($wisata['harga_tiket'] ?? 'Gratis') ?></p>
                </div>
            </div>

            <!-- Google Maps -->
            <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-start gap-4 sm:col-span-2 lg:col-span-1">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0 shadow-md">
                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Lokasi</p>
                    <?php if (!empty($wisata['link_gmaps'])): ?>
                        <a href="<?= esc($wisata['link_gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="text-base font-semibold text-teal-600 hover:text-teal-700 transition-colors inline-flex items-center gap-1">
                            Buka di Google Maps
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    <?php else: ?>
                        <p class="text-base font-semibold text-blue-900">Informasi belum tersedia</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Article Content -->
        <article class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden mb-12 animate-fade-in-up delay-300">
            <div class="p-8 md:p-12">
                <!-- Section title -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gradient-to-b from-teal-400 to-teal-600 rounded-full"></div>
                    <h2 class="text-2xl font-bold text-blue-900">Tentang Wisata Ini</h2>
                </div>

                <!-- Description -->
                <div class="wisata-content text-gray-700 leading-relaxed text-base md:text-lg">
                    <?= $wisata['deskripsi'] ?? '<p class="text-gray-400 italic">Deskripsi wisata belum tersedia.</p>' ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-t border-gray-100 px-8 md:px-12 py-6 bg-slate-50/50">
                <div class="flex flex-wrap gap-4">
                    <?php if (!empty($wisata['link_gmaps'])): ?>
                        <a href="<?= esc($wisata['link_gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="btn-maps inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white font-semibold rounded-xl hover:from-teal-600 hover:to-teal-700 transition-all shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.134 2 5 5.134 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.866-3.134-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"></path></svg>
                            Lihat Lokasi di Maps
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('wisata') ?>" class="inline-flex items-center justify-center px-6 py-3 bg-white text-blue-900 font-semibold rounded-xl border-2 border-blue-200 hover:bg-blue-50 hover:border-blue-300 transition-all">
                        <i class="fas fa-th-large mr-2"></i>
                        Semua Wisata
                    </a>
                    <a href="<?= base_url('/') ?>#wisata" class="inline-flex items-center justify-center px-6 py-3 bg-white text-gray-600 font-semibold rounded-xl border-2 border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all">
                        <i class="fas fa-home mr-2"></i>
                        Beranda
                    </a>
                </div>
            </div>
        </article>

        <!-- Wisata Lainnya / Rekomendasi -->
        <?php if (!empty($wisataLainnya)): ?>
            <section class="mt-16">
                <div class="text-center mb-10">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                        <i class="fas fa-compass mr-2"></i> Jelajahi Lebih
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-blue-900">Wisata Lainnya</h2>
                    <p class="text-gray-500 mt-2 max-w-xl mx-auto">Temukan destinasi wisata menarik lainnya di desa kami</p>
                    <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($wisataLainnya as $item): ?>
                        <a href="<?= base_url('wisata/' . ($item['id'] ?? '')) ?>" class="reco-card block bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 group">
                            <div class="h-48 overflow-hidden relative">
                                <img src="<?= esc($item['foto'] ? base_url('uploads/wisata/' . $item['foto']) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2070&auto=format&fit=crop') ?>" alt="<?= esc($item['nama_wisata'] ?? 'Wisata Desa') ?>" class="w-full h-full object-cover reco-img">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                            </div>
                            <div class="p-5">
                                <h3 class="text-base font-bold text-blue-900 mb-1.5 group-hover:text-teal-600 transition-colors"><?= esc($item['nama_wisata'] ?? 'Wisata Desa') ?></h3>
                                <p class="text-gray-500 text-sm mb-3 line-clamp-2"><?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 100, '...')) ?></p>
                                <span class="inline-flex items-center text-xs font-semibold text-teal-600">
                                    Selengkapnya
                                    <svg class="w-3.5 h-3.5 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>
