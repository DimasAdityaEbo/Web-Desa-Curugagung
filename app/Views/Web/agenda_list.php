<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Agenda - Desa</title>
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
                <h1 class="mt-6 text-4xl font-bold text-blue-900">Daftar Agenda & Kegiatan</h1>
                <p class="mt-4 text-lg text-gray-600">Seluruh agenda dan kegiatan desa yang akan datang.</p>
            </div>

            <?php if (empty($agenda)): ?>
                <div class="bg-gray-50 border border-gray-200 rounded-3xl p-12 text-center">
                    <h2 class="text-xl font-semibold text-blue-900 mb-3">Belum ada agenda</h2>
                    <p class="text-gray-600">Saat ini belum ada agenda yang tersedia.</p>
                </div>
            <?php else: ?>
                <div class="space-y-5">
                    <?php foreach ($agenda as $item): ?>
                        <?php
                            $startDate = ! empty($item['tgl_mulai']) ? date('d F Y', strtotime($item['tgl_mulai'])) : '-';
                            $endDate = ! empty($item['tgl_selesai']) ? date('d F Y', strtotime($item['tgl_selesai'])) : '';
                            $dateLabel = $endDate && $endDate !== $startDate ? $startDate . ' - ' . $endDate : $startDate;
                            $location = $item['lokasi'] ?? 'Lokasi belum ditentukan';
                        ?>
                        <article class="bg-white rounded-3xl border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 p-6 md:p-8">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">
                                            <i class="fas fa-calendar-alt mr-2"></i>
                                            Agenda
                                        </span>
                                        <span class="text-sm text-gray-500"><?= esc($dateLabel) ?></span>
                                    </div>
                                    <h2 class="text-xl font-bold text-blue-900 leading-snug"><?= esc($item['nama_kegiatan'] ?? 'Agenda Desa') ?></h2>
                                    <p class="mt-4 text-sm text-gray-600 leading-relaxed">
                                        <?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 220, '...')) ?>
                                    </p>
                                </div>
                                <div class="md:text-right text-sm text-gray-600">
                                    <div class="flex items-center md:justify-end gap-2">
                                        <i class="fas fa-map-marker-alt text-green-600"></i>
                                        <span><?= esc($location) ?></span>
                                    </div>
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
