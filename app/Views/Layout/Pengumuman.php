<?php
$pengumumanItems = $pengumuman ?? [];
$urgencyLevels = [
    ['label' => 'Sangat Penting', 'bg' => 'bg-red-100 text-red-700', 'border' => 'border-red-600 text-red-600', 'text' => 'text-red-600'],
    ['label' => 'Penting', 'bg' => 'bg-yellow-100 text-yellow-800', 'border' => 'border-yellow-500 text-yellow-800', 'text' => 'text-yellow-600'],
    ['label' => 'Informasi', 'bg' => 'bg-green-100 text-green-700', 'border' => 'border-green-600 text-green-600', 'text' => 'text-green-600'],
];
?>

<!-- Section Pengumuman Desa -->
<section id="pengumuman" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Pengumuman Resmi</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Pemberitahuan, himbauan, dan informasi penting langsung dari Pemerintah Desa untuk seluruh warga.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php if (empty($pengumumanItems)): ?>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-12 text-center">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada pengumuman</h3>
                <p class="text-gray-600">Silakan tambahkan pengumuman resmi melalui panel admin agar dapat ditampilkan di beranda.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($pengumumanItems as $index => $item): ?>
                    <?php
                        $level = $urgencyLevels[$index] ?? $urgencyLevels[2];
                        $date = ! empty($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : '-';
                        $excerpt = esc(mb_strimwidth(strip_tags($item['isi'] ?? ''), 0, 170, '...'));
                    ?>
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border-t-4 <?= esc($level['border']) ?> flex flex-col justify-between p-6 relative group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="<?= esc($level['bg']) ?> text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider flex items-center">
                                    <span class="w-2 h-2 <?= esc($level['text']) ?> rounded-full mr-2 animate-ping"></span>
                                    <?= esc($level['label']) ?>
                                </span>
                                <span class="text-xs font-medium text-gray-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <?= esc($date) ?>
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-blue-900 mb-3 group-hover:text-green-600 transition-colors">
                                <?= esc($item['judul'] ?? 'Pengumuman Desa') ?>
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                <?= $excerpt ?: 'Informasi resmi belum tersedia.' ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-medium text-gray-400 italic">Tanpa Lampiran</span>
                            <a href="<?= esc(base_url('pengumuman/' . ($item['id'] ?? 0))) ?>" class="text-sm font-bold text-blue-800 hover:text-green-600 flex items-center transition-colors">
                                Lihat Detail
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="<?= esc(base_url('pengumuman')) ?>" class="inline-flex items-center justify-center bg-blue-800 text-white hover:bg-blue-900 font-semibold py-3 px-8 rounded-full shadow-md hover:shadow-lg transition-all duration-300">
                    Lihat Semua Pengumuman
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
