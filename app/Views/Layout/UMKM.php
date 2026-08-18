<?php
$umkmItems = $umkm ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop';
?>

<!-- Section UMKM Desa -->
<section id="umkm" class="bg-white py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-store mr-2"></i> Ekonomi Warga
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Katalog UMKM Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Dukung roda perekonomian desa dengan membeli produk lokal berkualitas karya warga desa kami.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if (empty($umkmItems)): ?>
            <div class="bg-slate-50 rounded-3xl p-12 text-center border border-slate-200">
                <div class="w-16 h-16 bg-teal-50 text-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-store"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-2">Belum Ada Data UMKM</h3>
                <p class="text-slate-500">Silakan tambahkan data UMKM melalui panel admin untuk menampilkan informasi ini di beranda.</p>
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

        <div class="text-center mt-12">
            <a href="<?= esc(base_url('umkm')) ?>" class="inline-block bg-white text-blue-900 border-2 border-blue-900 hover:bg-blue-900 hover:text-white font-bold py-3.5 px-8 rounded-full transition-colors duration-300 shadow-sm">
                Lihat Semua UMKM
            </a>
        </div>

    </div>
</section>
