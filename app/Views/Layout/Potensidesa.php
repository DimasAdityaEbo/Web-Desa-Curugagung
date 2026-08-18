<?php
$potensiItems = $potensi ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop';
?>

<!-- Section Potensi Desa -->
<section id="potensi" class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-seedling mr-2"></i> Kekayaan Lokal
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Potensi Unggulan Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Menggali dan mengoptimalkan kekayaan alam serta kreativitas masyarakat untuk kemandirian ekonomi.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if (empty($potensiItems)): ?>
            <div class="bg-white rounded-3xl shadow-sm p-12 text-center border border-slate-200">
                <div class="w-16 h-16 bg-teal-50 text-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-2">Belum Ada Data Potensi</h3>
                <p class="text-slate-500">Silakan tambahkan data potensi melalui panel admin agar dapat ditampilkan di sini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($potensiItems as $item): ?>
                    <a href="<?= base_url('potensi/' . ($item['id'] ?? '')) ?>" class="block bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-100 group flex flex-col">
                        <div class="h-60 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/potensi/' . $item['foto']) : $placeholderImage) ?>" alt="<?= esc($item['kategori'] ?? 'Potensi Desa') ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow">
                                    Potensi Desa
                                </span>
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-extrabold text-blue-900 mb-2 group-hover:text-teal-600 transition-colors"><?= esc($item['kategori'] ?? 'Potensi Desa') ?></h3>
                                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                                    <?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 140, '...')) ?>
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-teal-600 group-hover:text-teal-700">
                                <span>Lihat Selengkapnya</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="<?= esc(base_url('potensi')) ?>" class="inline-block bg-white text-blue-900 border-2 border-blue-900 hover:bg-blue-900 hover:text-white font-bold py-3.5 px-8 rounded-full transition-colors duration-300 shadow-sm">
                    Lihat Semua Potensi
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
