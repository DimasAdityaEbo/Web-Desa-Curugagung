<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($potensi['kategori'] ?? 'Detail Potensi') ?> - Potensi Desa <?= esc($settings['nama_desa'] ?? 'Curugagung') ?></title>
    <meta name="description" content="<?= esc(mb_strimwidth(strip_tags($potensi['deskripsi'] ?? ''), 0, 160, '...')) ?>">
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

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
        .potensi-content p { margin-bottom: 1rem; line-height: 1.8; }
        .potensi-content h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #1e3a5f; }
        .potensi-content ul, .potensi-content ol { margin-left: 1.5rem; margin-bottom: 1rem; }
        .potensi-content li { margin-bottom: 0.5rem; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <!-- Hero Image Section -->
    <section class="hero-detail h-[50vh] md:h-[60vh] relative bg-slate-950">
        <img
            src="<?= esc($potensi['foto'] ? base_url('uploads/potensi/' . $potensi['foto']) : 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop') ?>"
            alt="<?= esc($potensi['kategori'] ?? 'Potensi Desa') ?>"
            class="w-full h-full object-cover"
        >
        <div class="absolute inset-0 z-10 flex flex-col justify-end">
            <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12">
                <nav class="mb-6">
                    <a href="<?= base_url('/') ?>#potensi" class="inline-flex items-center text-sm font-medium text-white/80 hover:text-white transition-colors backdrop-blur-sm bg-white/10 px-4 py-2 rounded-full border border-white/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Beranda
                    </a>
                </nav>

                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-emerald-500/30 text-emerald-200 border border-emerald-400/30 mb-4">
                        <i class="fas fa-seedling mr-2"></i> Potensi Desa
                    </span>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                        <?= esc($potensi['kategori'] ?? 'Potensi Desa') ?>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 pb-20">
        <!-- Article Content -->
        <article class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden mb-12">
            <div class="p-8 md:p-12">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gradient-to-b from-emerald-400 to-emerald-600 rounded-full"></div>
                    <h2 class="text-2xl font-bold text-blue-900">Deskripsi Potensi</h2>
                </div>

                <div class="potensi-content text-gray-700 leading-relaxed text-base md:text-lg">
                    <?= $potensi['deskripsi'] ?? '<p class="text-gray-400 italic">Deskripsi potensi belum tersedia.</p>' ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-t border-gray-100 px-8 md:px-12 py-6 bg-slate-50/50 flex flex-wrap gap-4">
                <a href="<?= base_url('potensi') ?>" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold rounded-xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-md">
                    <i class="fas fa-th-large mr-2"></i>
                    Semua Potensi
                </a>
                <a href="<?= base_url('/') ?>#potensi" class="inline-flex items-center justify-center px-6 py-3 bg-white text-gray-600 font-semibold rounded-xl border border-gray-200 hover:bg-gray-50 transition-all">
                    <i class="fas fa-home mr-2"></i>
                    Beranda
                </a>
            </div>
        </article>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>