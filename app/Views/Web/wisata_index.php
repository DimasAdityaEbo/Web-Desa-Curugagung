<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wisata Desa - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <meta name="description" content="Jelajahi destinasi wisata terbaik di <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?>. Dari alam yang asri hingga pengalaman budaya yang tak terlupakan.">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        .hero-wisata {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-wisata::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(20, 184, 166, 0.15) 0%, transparent 70%);
            animation: float 8s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
        }

        .card-wisata {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-wisata:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        .card-wisata:hover .card-img {
            transform: scale(1.1);
        }
        .card-img {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Section -->
    <section class="hero-wisata pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 mb-6">
                    <i class="fas fa-mountain mr-2"></i> Wisata Desa
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Destinasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-green-300">Wisata Unggulan</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Jelajahi keindahan alam dan pesona budaya di desa kami. Temukan pengalaman wisata yang tak terlupakan.
                </p>
            </div>
        </div>
        <!-- Decorative wave -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f8fafc"/>
            </svg>
        </div>
    </section>

    <!-- Wisata List Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 -mt-6">
        <?php if (empty($wisata)): ?>
            <div class="bg-white rounded-3xl shadow-md p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-map-marked-alt text-3xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-3">Belum ada data wisata</h3>
                <p class="text-gray-500 max-w-md mx-auto">Silakan tambahkan destinasi wisata melalui panel admin untuk menampilkan informasi ini.</p>
            </div>
        <?php else: ?>
            <!-- Stats Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10 flex flex-wrap items-center justify-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-teal-600"><?= count($wisata) ?></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Destinasi Wisata</p>
                </div>
                <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                <div>
                    <p class="text-3xl font-extrabold text-blue-900"><i class="fas fa-compass text-2xl"></i></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Siap Dijelajahi</p>
                </div>
                <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                <div>
                    <p class="text-3xl font-extrabold text-green-600"><i class="fas fa-leaf text-2xl"></i></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Wisata Alam</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($wisata as $item): ?>
                    <a href="<?= base_url('wisata/' . ($item['id'] ?? '')) ?>" class="card-wisata block bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 group">
                        <div class="h-60 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/wisata/' . $item['foto']) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2070&auto=format&fit=crop') ?>" alt="<?= esc($item['nama_wisata'] ?? 'Wisata Desa') ?>" class="w-full h-full object-cover card-img">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="inline-block bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm uppercase tracking-wider">Wisata Desa</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-blue-900 mb-2 group-hover:text-teal-600 transition-colors"><?= esc($item['nama_wisata'] ?? 'Wisata Desa') ?></h3>
                            <p class="text-gray-600 text-sm mb-4 leading-relaxed"><?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 120, '...')) ?></p>

                            <div class="flex flex-wrap gap-3 mb-4">
                                <?php if (!empty($item['jam_buka'])): ?>
                                    <span class="inline-flex items-center text-xs text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                                        <i class="fas fa-clock mr-1.5 text-teal-500"></i><?= esc($item['jam_buka']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($item['harga_tiket'])): ?>
                                    <span class="inline-flex items-center text-xs text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                                        <i class="fas fa-ticket-alt mr-1.5 text-teal-500"></i><?= esc($item['harga_tiket']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <span class="inline-flex items-center text-sm font-semibold text-teal-600 group-hover:text-teal-700 transition-colors">
                                Lihat Detail
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>
