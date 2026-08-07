<?php
$potensiItems = $potensi ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop';
?>

<!-- Section Potensi Desa -->
<section id="potensi" class="bg-white py-20 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-blue-900">Potensi Unggulan Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Menggali dan mengoptimalkan kekayaan alam serta kreativitas masyarakat untuk mewujudkan kemandirian ekonomi desa.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php if (empty($potensiItems)): ?>
            <div class="bg-white rounded-3xl shadow-md p-12 text-center border border-gray-200">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data potensi desa</h3>
                <p class="text-gray-600">Silakan tambahkan data potensi melalui panel admin untuk menampilkan informasi ini di beranda.</p>
            </div>
        <?php else: ?>
            <div class="flex flex-wrap justify-center gap-8">
                <?php foreach ($potensiItems as $item): ?>
                    <a href="<?= base_url('potensi/' . ($item['id'] ?? '')) ?>" class="block w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.5rem)] bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden group border-b-4 border-green-600 flex flex-col no-underline">
                        <div class="h-56 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/potensi/' . $item['foto']) : $placeholderImage) ?>" alt="<?= esc($item['kategori'] ?? 'Potensi Desa') ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-blue-900 mb-2 group-hover:text-green-600 transition-colors"><?= esc($item['kategori'] ?? 'Potensi Desa') ?></h3>
                                <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                    <?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 160, '...')) ?>
                                </p>
                            </div>
                            <span class="inline-flex items-center text-sm font-semibold text-blue-800 hover:text-blue-900">
                                Lihat Selengkapnya
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
