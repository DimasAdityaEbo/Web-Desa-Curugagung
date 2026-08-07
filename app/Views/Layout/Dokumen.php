<?php
$dokumenItems = $dokumen ?? [];
?>

<!-- Section Dokumen Resmi Desa -->
<section id="dokumen" class="bg-white py-20 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Produk Hukum & Dokumen Resmi</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Wujud komitmen transparansi Pemerintah Desa melalui publikasi dokumen dan laporan kinerja yang dapat diakses oleh publik.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-8">
            <div class="flex flex-wrap gap-2">
                <button class="px-4 py-2 bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition-colors">Semua</button>
                <button class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 rounded-lg text-sm font-medium transition-colors">Peraturan Desa</button>
                <button class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 rounded-lg text-sm font-medium transition-colors">APBDes</button>
                <button class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 rounded-lg text-sm font-medium transition-colors">RPJMDes</button>
                <button class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 rounded-lg text-sm font-medium transition-colors">RKPDes</button>
                <button class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 rounded-lg text-sm font-medium transition-colors">SOP</button>
            </div>

            <div class="relative w-full lg:w-72">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" placeholder="Cari nomor/nama dokumen...">
            </div>
        </div>

        <?php if (empty($dokumenItems)): ?>
            <div class="bg-gray-50 rounded-3xl shadow-sm border border-gray-200 p-12 text-center">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada dokumen tersedia</h3>
                <p class="text-gray-600">Silakan tambahkan dokumen melalui panel admin untuk menampilkan daftar dokumen resmi di beranda.</p>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                <div class="hidden md:grid md:grid-cols-12 bg-gray-50 border-b border-gray-200 px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">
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
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center border-b border-gray-100 px-6 py-5 hover:bg-blue-50/50 transition-colors group">
                        <div class="md:col-span-6 lg:col-span-7 flex items-start gap-4">
                            <div class="bg-red-50 text-red-600 p-3 rounded-lg flex-shrink-0 group-hover:bg-red-100 transition-colors">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 16l4-5h-3V4h-2v7H8l4 5zm9-13h-6v2h6v14H3V5h6V3H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-900 mb-1"><?= esc($item['judul'] ?? 'Dokumen Resmi') ?></h4>
                                <p class="text-sm text-gray-500 leading-snug">Tanggal: <?= esc(date('d M Y', strtotime($item['created_at'] ?? 'now'))) ?> • Unduhan: <?= esc($item['total_download'] ?? 0) ?></p>
                                <span class="md:hidden mt-2 inline-block text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded"><?= esc($category) ?></span>
                            </div>
                        </div>
                        <div class="hidden md:block md:col-span-3 lg:col-span-2">
                            <span class="text-xs font-bold text-blue-700 bg-blue-50 px-3 py-1.5 rounded-full border border-blue-100"><?= esc($category) ?></span>
                        </div>
                        <div class="md:col-span-3 lg:col-span-3 flex justify-start md:justify-end">
                            <a href="<?= esc($downloadUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-300 shadow-sm hover:shadow">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh PDF
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="flex justify-between items-center mt-6">
                <span class="text-sm text-gray-500">Menampilkan <?= count($dokumenItems) ?> dokumen terbaru</span>
                <a href="#dokumen" class="text-blue-800 font-semibold hover:text-green-600 transition-colors">Lihat Semua Dokumen</a>
            </div>
        <?php endif; ?>
    </div>
</section>
