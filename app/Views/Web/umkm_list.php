<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar UMKM - Desa</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-12">
                <a href="<?= esc(base_url()) ?>" class="inline-flex items-center text-sm font-semibold text-blue-800 hover:text-green-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Beranda
                </a>
                <h1 class="mt-6 text-4xl font-bold text-blue-900">Daftar UMKM Desa</h1>
                <p class="mt-4 text-lg text-gray-600">Jelajahi berbagai produk dan usaha lokal yang menjadi kekuatan ekonomi desa.</p>
            </div>

            <?php if (empty($umkm)): ?>
                <div class="bg-gray-50 border border-gray-200 rounded-3xl p-12 text-center">
                    <h2 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data UMKM</h2>
                    <p class="text-gray-600">Tidak ada data UMKM yang tersedia saat ini.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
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
                        <article class="bg-white rounded-3xl border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                            <div class="h-56 overflow-hidden">
                                <img src="<?= esc($item['foto'] ? base_url('uploads/umkm/' . $item['foto']) : $placeholderImage) ?>" alt="<?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 flex-grow flex flex-col">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">
                                        <i class="fas fa-store mr-2"></i>
                                        UMKM
                                    </span>
                                    <span class="text-xs text-gray-500"><?= esc($item['lokasi'] ?? 'Lokasi belum ada') ?></span>
                                </div>
                                <h2 class="text-xl font-bold text-blue-900 leading-snug"><?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?></h2>
                                <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                                    <?= esc(mb_strimwidth($item['deskripsi'] ?? $item['produk'] ?? 'Deskripsi belum tersedia', 0, 180, '...')) ?>
                                </p>
                                <div class="mt-5 space-y-2 text-sm text-gray-600">
                                    <?php if (! empty($item['pemilik'])): ?>
                                        <div class="flex items-center gap-2"><i class="fas fa-user text-green-600"></i><span><?= esc($item['pemilik']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (! empty($item['produk'])): ?>
                                        <div class="flex items-start gap-2"><i class="fas fa-box text-green-600 mt-1"></i><span><?= esc($item['produk']) ?></span></div>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <a href="<?= esc($contactUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center font-semibold text-green-700 hover:text-green-800">
                                        Hubungi penjual
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>
