<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar UMKM Desa - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <meta name="description" content="Katalog produk dan usaha lokal warga Desa Curugagung.">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        .hero-umkm {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
            position: relative;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Section -->
    <section class="hero-umkm pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 mb-6">
                    <i class="fas fa-store mr-2"></i> Ekonomi Warga
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Katalog <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-green-300">UMKM Desa</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Dukung roda perekonomian desa dengan membeli produk lokal berkualitas karya warga desa kami.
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
        <?php if (empty($umkm)): ?>
            <div class="bg-white rounded-3xl shadow-md p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-store text-3xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-3">Belum ada data UMKM</h3>
                <p class="text-gray-500 max-w-md mx-auto">Silakan tambahkan data UMKM melalui panel admin.</p>
            </div>
        <?php else: ?>
            <!-- Stats Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10 flex flex-wrap items-center justify-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-teal-600"><?= count($umkm) ?></p>
                    <p class="text-sm text-gray-500 font-medium mt-1">Usaha Terdaftar</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($umkm as $item): ?>
                    <?php
                        $placeholderImage = 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop';
                        $contactUrl = '#';
                        if (! empty($item['kontak'])) {
                            $digits = preg_replace('/[^0-9+]/', '', $item['kontak']);
                            if (preg_match('/^\+?[0-9]{8,15}$/', $digits)) {
                                $contactUrl = 'https://wa.me/' . ltrim($digits, '+');
                            } elseif (preg_match('/^[0-9]{7,15}$/', $digits)) {
                                $contactUrl = 'tel:' . $digits;
                            }
                        }
                    ?>
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-slate-100 flex flex-col group">
                        <div class="h-60 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/umkm/' . $item['foto']) : $placeholderImage) ?>" alt="<?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <div class="absolute top-4 right-4 bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                <?= esc($item['produk'] ? strtok($item['produk'], ',') : 'UMKM') ?>
                            </div>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-extrabold text-blue-900 mb-3 group-hover:text-teal-600 transition-colors"><?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?></h3>

                                <div class="space-y-2 mb-4 text-xs text-slate-500 font-medium">
                                    <?php if (! empty($item['pemilik'])): ?>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user-circle text-teal-500 text-sm"></i>
                                            <span><strong>Pemilik:</strong> <?= esc($item['pemilik']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (! empty($item['lokasi'])): ?>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-map-marker-alt text-teal-500 text-sm"></i>
                                            <span><strong>Lokasi:</strong> <?= esc($item['lokasi']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <p class="text-slate-600 text-sm leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100 mb-6">
                                    <strong>Produk:</strong> <?= esc(mb_strimwidth($item['produk'] ?? $item['deskripsi'] ?? '', 0, 120, '...')) ?>
                                </p>
                            </div>

                            <div class="mt-auto">
                                <a href="<?= esc($contactUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-center px-4 py-3 bg-gradient-to-r from-teal-500 to-emerald-600 hover:from-teal-600 hover:to-emerald-700 text-white font-bold text-sm rounded-xl transition-all shadow-sm gap-2">
                                    <i class="fab fa-whatsapp text-lg"></i>
                                    Hubungi Penjual
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>
