<?php
$pengumumanItems = $pengumuman ?? [];
?>

<!-- Section Pengumuman Desa -->
<section id="pengumuman" class="bg-white py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-bullhorn mr-2"></i> Informasi Resmi
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Pengumuman Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Pemberitahuan resmi dan informasi penting dari Pemerintah Desa untuk seluruh warga.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if (empty($pengumumanItems)): ?>
            <div class="bg-slate-50 rounded-3xl p-12 text-center border border-slate-200 shadow-sm">
                <div class="w-16 h-16 bg-teal-50 text-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-2">Belum Ada Pengumuman</h3>
                <p class="text-slate-500">Silakan tambahkan pengumuman resmi melalui panel admin untuk menampilkan informasi di sini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($pengumumanItems as $index => $item): ?>
                    <?php
                        $date = ! empty($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : '-';
                        $excerpt = esc(mb_strimwidth(strip_tags($item['isi'] ?? ''), 0, 150, '...'));
                    ?>
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-slate-100 flex flex-col justify-between p-7 group">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="bg-teal-50 text-teal-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-teal-200 flex items-center">
                                    <i class="fas fa-bullhorn text-teal-500 mr-1.5 text-xs"></i> Resmi
                                </span>
                                <span class="text-xs font-semibold text-slate-400 flex items-center">
                                    <i class="far fa-calendar-alt mr-1.5 text-teal-500"></i> <?= esc($date) ?>
                                </span>
                            </div>

                            <h3 class="text-xl font-extrabold text-blue-900 mb-3 group-hover:text-teal-600 transition-colors leading-snug">
                                <?= esc($item['judul'] ?? 'Pengumuman Desa') ?>
                            </h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6">
                                <?= $excerpt ?: 'Informasi resmi belum tersedia.' ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-400">Pengumuman Desa</span>
                            <a href="<?= esc(base_url('pengumuman/' . ($item['id'] ?? 0))) ?>" class="text-sm font-bold text-teal-600 hover:text-teal-700 flex items-center gap-1">
                                Lihat Detail
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="<?= esc(base_url('pengumuman')) ?>" class="inline-block bg-white text-blue-900 border-2 border-blue-900 hover:bg-blue-900 hover:text-white font-bold py-3.5 px-8 rounded-full transition-colors duration-300 shadow-sm">
                    Lihat Semua Pengumuman
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
