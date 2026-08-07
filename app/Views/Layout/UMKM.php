<?php
$umkmItems = $umkm ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop';
?>

<!-- Section UMKM Desa -->
<section id="umkm" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-blue-900">Katalog UMKM Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Dukung roda perekonomian desa dengan membeli produk lokal berkualitas karya warga desa kami.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php if (empty($umkmItems)): ?>
            <div class="bg-white rounded-3xl shadow-md p-12 text-center border border-gray-200">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data UMKM</h3>
                <p class="text-gray-600">Silakan tambahkan data UMKM melalui panel admin untuk menampilkan informasi ini di beranda.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($umkmItems as $item): ?>
                    <?php
                        $contactUrl = '#';
                        if (! empty($item['kontak'])) {
                            $digits = preg_replace('/[^0-9+]/', '', $item['kontak']);
                            if (preg_match('/^\+?[0-9]{8,15}$/', $digits)) {
                                $clean = ltrim($digits, '+');
                                $contactUrl = 'https://wa.me/' . $clean;
                            } elseif (preg_match('/^[0-9]{7,15}$/', $digits)) {
                                $contactUrl = 'tel:' . $digits;
                            }
                        }
                    ?>
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group">
                        <div class="h-56 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/umkm/' . $item['foto']) : $placeholderImage) ?>" alt="<?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-4 right-4 bg-blue-800 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                <?= esc($item['produk'] ? strtok($item['produk'], ',') : 'UMKM') ?>
                            </div>
                        </div>

                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-xl font-bold text-blue-900 mb-3"><?= esc($item['nama_usaha'] ?? 'UMKM Desa') ?></h3>

                            <div class="space-y-2 mb-4 text-sm text-gray-600">
                                <?php if (! empty($item['pemilik'])): ?>
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 mr-2 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span><strong>Pemilik:</strong> <?= esc($item['pemilik']) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if (! empty($item['lokasi'])): ?>
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 mr-2 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span><strong>Lokasi:</strong> <?= esc($item['lokasi']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-6">
                                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                    <strong>Produk:</strong> <?= esc(mb_strimwidth($item['produk'] ?? $item['deskripsi'] ?? '', 0, 140, '...')) ?>
                                </p>
                            </div>

                            <div class="mt-auto">
                                <a href="<?= esc($contactUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-center px-4 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-colors shadow-sm gap-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    Hubungi Penjual
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="text-center mt-12">
            <a href="<?= esc(base_url('umkm')) ?>" class="inline-block bg-white text-blue-800 border-2 border-blue-800 hover:bg-blue-800 hover:text-white font-semibold py-3 px-8 rounded-full transition-colors duration-300">
                Lihat Semua UMKM
            </a>
        </div>

    </div>
</section>
