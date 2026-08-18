<?php
$dokumenItems = $dokumen ?? [];
?>

<!-- Section Dokumen Resmi Desa -->
<section id="dokumen" class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-file-alt mr-2"></i> Transparansi Publik
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Produk Hukum & Dokumen Resmi</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Publikasi dokumen resmi, peraturan desa, dan laporan keuangan yang terbuka bagi publik.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if (empty($dokumenItems)): ?>
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm">
                <div class="w-16 h-16 bg-teal-50 text-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-2">Belum Ada Dokumen Tersedia</h3>
                <p class="text-slate-500">Silakan tambahkan dokumen melalui panel admin untuk menampilkan daftar dokumen resmi di beranda.</p>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                <div class="hidden md:grid md:grid-cols-12 bg-slate-900 text-white px-8 py-5 text-xs font-bold uppercase tracking-wider">
                    <div class="md:col-span-6 lg:col-span-7">Nama Dokumen</div>
                    <div class="md:col-span-3 lg:col-span-2">Kategori</div>
                    <div class="md:col-span-3 lg:col-span-3 text-right">Aksi</div>
                </div>

                <?php foreach ($dokumenItems as $item): ?>
                    <?php
                        $filePath = trim($item['file_path'] ?? '');
                        $downloadUrl = '#';
                        if ($filePath !== '') {
                            $downloadUrl = preg_match('/^https?:\/\//i', $filePath)
                                ? $filePath
                                : base_url('uploads/dokumen/' . $filePath);
                        }
                        $category = $item['kategori_nama'] ?? 'Dokumen'
                    ?>
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center border-b border-slate-100 px-6 md:px-8 py-6 hover:bg-slate-50 transition-colors group">
                        <div class="md:col-span-6 lg:col-span-7 flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 text-xl border border-rose-100 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-900 text-base mb-1 group-hover:text-teal-600 transition-colors"><?= esc($item['judul'] ?? 'Dokumen Resmi') ?></h4>
                                <p class="text-xs font-medium text-slate-400">
                                    <i class="far fa-calendar-alt mr-1"></i> <?= esc(date('d M Y', strtotime($item['created_at'] ?? 'now'))) ?> 
                                    <span class="mx-1">•</span> 
                                    <i class="fas fa-download mr-1"></i> <?= esc($item['total_download'] ?? 0) ?> unduhan
                                </p>
                                <span class="md:hidden mt-2 inline-block text-xs font-bold text-teal-700 bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-200"><?= esc($category) ?></span>
                            </div>
                        </div>
                        <div class="hidden md:block md:col-span-3 lg:col-span-2">
                            <span class="text-xs font-bold text-teal-700 bg-teal-50 px-3 py-1 rounded-full border border-teal-200 uppercase tracking-wider"><?= esc($category) ?></span>
                        </div>
                        <div class="md:col-span-3 lg:col-span-3 flex justify-start md:justify-end">
                            <a href="<?= esc($downloadUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-emerald-600 hover:from-teal-600 hover:to-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm">
                                <i class="fas fa-download"></i>
                                Unduh File
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
