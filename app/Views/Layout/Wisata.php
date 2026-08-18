<?php
$wisataItems = $wisata ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2070&auto=format&fit=crop';
?>

<!-- Section Wisata Desa -->
<section id="wisata" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-blue-900">Destinasi Wisata Unggulan</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Jelajahi destinasi wisata terbaik di desa kami, dari alam yang asri hingga pengalaman budaya yang tak terlupakan.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php if (empty($wisataItems)): ?>
            <div class="bg-gray-50 border border-gray-200 rounded-3xl shadow-sm p-12 text-center">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data wisata</h3>
                <p class="text-gray-600">Silakan tambahkan destinasi wisata melalui panel admin agar dapat ditampilkan di beranda.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <?php foreach ($wisataItems as $index => $item): ?>
                    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 group flex flex-col">
                        <div class="relative overflow-hidden h-72">
                            <img
                                src="<?= esc($item['foto'] ? base_url('uploads/wisata/' . $item['foto']) : $placeholderImage) ?>"
                                alt="<?= esc($item['nama_wisata'] ?? 'Destinasi Wisata') ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black via-transparent to-transparent p-6 text-white">
                                <span class="text-sm uppercase tracking-[0.2em] font-semibold text-green-300">Wisata Desa</span>
                                <h3 class="mt-2 text-2xl font-bold"><?= esc($item['nama_wisata'] ?? 'Destinasi Wisata') ?></h3>
                            </div>
                        </div>

                        <div class="p-8 flex flex-col flex-1">
                            <p class="text-gray-600 leading-relaxed mb-6">
                                <?= esc(mb_strimwidth($item['deskripsi'] ?? 'Deskripsi belum tersedia', 0, 200, '...')) ?>
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-sm text-gray-700">
                                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                    <p class="font-semibold text-blue-900">Jam Buka</p>
                                    <p class="mt-2 text-gray-600"><?= esc($item['jam_buka'] ?? 'Informasi tidak tersedia') ?></p>
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                    <p class="font-semibold text-blue-900">Harga Tiket</p>
                                    <p class="mt-2 text-gray-600"><?= esc($item['harga_tiket'] ?? 'Gratis') ?></p>
                                </div>
                            </div>

                            <div class="mt-auto flex flex-col sm:flex-row gap-3">
                                <?php if (! empty($item['link_gmaps'])): ?>
                                    <a href="<?= esc($item['link_gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-3 bg-green-600 text-white font-semibold rounded-full hover:bg-green-700 transition-colors">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.134 2 5 5.134 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.866-3.134-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"></path></svg>
                                        Lihat Lokasi
                                    </a>
                                <?php endif; ?>
                                <a href="<?= base_url('wisata/' . $item['id']) ?>" class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-3 bg-white text-blue-900 font-semibold rounded-full border border-blue-200 hover:bg-blue-50 transition-colors">
                                    Detail Wisata
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="text-center mt-12">
            <a href="<?= esc(base_url('wisata')) ?>" class="inline-block bg-white text-blue-800 border-2 border-blue-800 hover:bg-blue-800 hover:text-white font-semibold py-3 px-8 rounded-full transition-colors duration-300">
                Lihat Semua Wisata
            </a>
        </div>

    </div>
</section>
