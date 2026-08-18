<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Agenda - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <meta name="description" content="Seluruh agenda dan kegiatan Pemerintah Desa Curugagung.">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        .hero-agenda {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
            position: relative;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Section -->
    <section class="hero-agenda pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 mb-6">
                    <i class="fas fa-calendar-alt mr-2"></i> Agenda Resmi
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Daftar Agenda <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-green-300">& Kegiatan</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Jadwal musyawarah, program kerja, dan acara kemasyarakatan yang akan datang.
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
        <?php if (empty($agenda)): ?>
            <div class="bg-white rounded-3xl shadow-md p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-calendar-times text-3xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-3">Belum ada agenda</h3>
                <p class="text-gray-500 max-w-md mx-auto">Saat ini belum ada agenda atau kegiatan yang tersedia.</p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($agenda as $item): ?>
                    <?php
                        $startDate = ! empty($item['tgl_mulai']) ? date('d F Y', strtotime($item['tgl_mulai'])) : '-';
                        $endDate = ! empty($item['tgl_selesai']) ? date('d F Y', strtotime($item['tgl_selesai'])) : '';
                        $dateLabel = $endDate && $endDate !== $startDate ? $startDate . ' - ' . $endDate : $startDate;
                        $location = $item['lokasi'] ?? 'Lokasi belum ditentukan';
                    ?>
                    <article class="bg-white rounded-2xl border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300 p-6 md:p-8 group">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                            <div>
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="bg-teal-50 text-teal-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-teal-200 flex items-center">
                                        <i class="fas fa-calendar-alt text-teal-500 mr-1.5"></i> Agenda
                                    </span>
                                    <span class="text-xs font-semibold text-slate-400"><i class="far fa-clock mr-1 text-teal-500"></i> <?= esc($dateLabel) ?></span>
                                </div>
                                <h2 class="text-xl font-extrabold text-blue-900 group-hover:text-teal-600 transition-colors leading-snug mb-2"><?= esc($item['nama_kegiatan'] ?? 'Agenda Desa') ?></h2>
                                <p class="text-slate-600 text-sm leading-relaxed max-w-3xl">
                                    <?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 220, '...')) ?>
                                </p>
                            </div>
                            <div class="flex-shrink-0 bg-slate-50 p-4 rounded-xl border border-slate-100 text-xs font-semibold text-slate-500 space-y-1">
                                <div class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-teal-500"></i><span><?= esc($location) ?></span></div>
                                <?php if (!empty($item['jam'])): ?>
                                    <div class="flex items-center gap-2"><i class="far fa-clock text-teal-500"></i><span><?= esc($item['jam']) ?></span></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>
