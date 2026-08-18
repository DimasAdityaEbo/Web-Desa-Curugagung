<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Potensi Desa - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <meta name="description" content="Menggali kekayaan alam dan keanekaragaman potensi ekonomi <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?>.">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        .hero-potensi {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #059669 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-potensi::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
            animation: float 8s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
        }

        .card-potensi {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-potensi:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        .card-potensi:hover .card-img {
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
    <section class="hero-potensi pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-6">
                    <i class="fas fa-seedling mr-2"></i> Kekayaan Lokal
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Potensi <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-teal-300 to-green-300">Unggulan Desa</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Menggali dan mengoptimalkan kekayaan alam serta kreativitas masyarakat untuk mewujudkan kemandirian ekonomi desa.
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f8fafc"/>
            </svg>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 -mt-6">
        <?php if (empty($potensi)): ?>
            <div class="bg-white rounded-3xl shadow-md p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-leaf text-3xl text-emerald-400"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-3">Belum ada data potensi desa</h3>
                <p class="text-gray-500 max-w-md mx-auto">Silakan tambahkan data potensi melalui panel admin untuk menampilkan informasi ini.</p>
            </div>
        <?php else: ?>
            <!-- Stats Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10 flex flex-wrap items-center justify-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-emerald-600"><?= count($potensi) ?></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Sektor Potensi</p>
                </div>
                <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                <div>
                    <p class="text-3xl font-extrabold text-blue-900"><i class="fas fa-chart-line text-2xl"></i></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Pengembangan Berkelanjutan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($potensi as $item): ?>
                    <a href="<?= base_url('potensi/' . ($item['id'] ?? '')) ?>" class="card-potensi block bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 group flex flex-col">
                        <div class="h-60 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/potensi/' . $item['foto']) : 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop') ?>" alt="<?= esc($item['kategori'] ?? 'Potensi Desa') ?>" class="w-full h-full object-cover card-img">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="inline-block bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm uppercase tracking-wider">Potensi Desa</span>
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-blue-900 mb-2 group-hover:text-emerald-600 transition-colors"><?= esc($item['kategori'] ?? 'Potensi Desa') ?></h3>
                                <p class="text-gray-600 text-sm mb-4 leading-relaxed"><?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 140, '...')) ?></p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-emerald-600 group-hover:text-emerald-700">
                                <span>Lihat Detail</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>