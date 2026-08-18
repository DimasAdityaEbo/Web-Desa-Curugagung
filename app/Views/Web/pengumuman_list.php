<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Pengumuman - Desa</title>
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
                <h1 class="mt-6 text-4xl font-bold text-blue-900">Daftar Pengumuman</h1>
                <p class="mt-4 text-lg text-gray-600">Semua pengumuman resmi desa yang aktif dan bisa dibaca oleh masyarakat.</p>
            </div>

            <?php if (empty($pengumuman)): ?>
                <div class="bg-gray-50 border border-gray-200 rounded-3xl p-12 text-center">
                    <h2 class="text-xl font-semibold text-blue-900 mb-3">Belum ada pengumuman</h2>
                    <p class="text-gray-600">Tidak ada pengumuman aktif yang tersedia saat ini.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    <?php foreach ($pengumuman as $item): ?>
                        <?php $date = ! empty($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : '-'; ?>
                        <article class="bg-white rounded-3xl border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                            <div class="p-6 flex-grow">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">
                                        <i class="fas fa-bullhorn mr-2"></i>
                                        Pengumuman
                                    </span>
                                    <span class="text-sm text-gray-500"><?= esc($date) ?></span>
                                </div>
                                <h2 class="text-xl font-bold text-blue-900 leading-snug"><?= esc($item['judul'] ?? 'Pengumuman Desa') ?></h2>
                                <p class="mt-4 text-sm text-gray-600 leading-relaxed">
                                    <?= esc(mb_strimwidth(strip_tags($item['isi'] ?? ''), 0, 160, '...')) ?>
                                </p>
                            </div>
                            <div class="px-6 pb-6 mt-auto">
                                <a href="<?= esc(base_url('pengumuman/' . ($item['id'] ?? 0))) ?>" class="inline-flex items-center font-semibold text-green-700 hover:text-green-800">
                                    Baca selengkapnya
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>
