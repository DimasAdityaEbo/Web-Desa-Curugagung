<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pengumuman - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <meta name="description" content="Seluruh pengumuman resmi dan himbauan dari Pemerintah Desa Curugagung.">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        .hero-pengumuman {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
            position: relative;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Section -->
    <section class="hero-pengumuman pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 mb-6">
                    <i class="fas fa-bullhorn mr-2"></i> Pengumuman Resmi
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Daftar <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-green-300">Pengumuman Desa</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Semua pemberitahuan dan informasi penting dari Pemerintah Desa untuk warga.
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C240 120 120 120 60 120H0Z" fill="#f8fafc"/>
            </svg>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 -mt-6">
        <?php if (empty($pengumuman)): ?>
            <div class="bg-white rounded-3xl shadow-md p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bullhorn text-3xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-3">Belum ada pengumuman</h3>
                <p class="text-gray-500 max-w-md mx-auto">Saat ini belum ada pengumuman aktif yang dipublikasikan.</p>
            </div>
        <?php else: ?>
            <!-- Stats Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10 flex flex-wrap items-center justify-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-teal-600"><?= count($pengumuman) ?></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Pengumuman Aktif</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($pengumuman as $item): ?>
                    <?php $date = ! empty($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : '-'; ?>
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-slate-100 flex flex-col justify-between p-7 group">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="bg-teal-50 text-teal-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-teal-200 flex items-center">
                                    <i class="fas fa-bullhorn text-teal-500 mr-1.5 text-xs"></i> Resmi
                                </span>
                                <span class="text-xs font-semibold text-slate-400 flex items-center">
                                    <i class="far fa-calendar-alt mr-1.5 text-teal-500"></i> <?= esc($date) ?>
                                </span>
                            </div>

                            <h3 class="text-xl font-extrabold text-blue-900 mb-3 group-hover:text-teal-600 transition-colors leading-snug">
                                <?= esc($item['judul'] ?? 'Pengumuman Desa') ?>
                            </h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6">
                                <?= esc(mb_strimwidth(strip_tags($item['isi'] ?? ''), 0, 160, '...')) ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-400">Pemerintah Desa</span>
                            <a href="<?= esc(base_url('pengumuman/' . ($item['id'] ?? 0))) ?>" class="text-sm font-bold text-teal-600 hover:text-teal-700 flex items-center gap-1">
                                Baca Selengkapnya
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>
