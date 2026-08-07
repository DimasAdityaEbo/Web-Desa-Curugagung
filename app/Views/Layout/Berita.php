<!-- Section Berita Desa -->
<?php
$monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$headline = $berita[0] ?? null;
$cards = array_slice($berita, 1);
if (! function_exists('format_indonesia_date')) {
    function format_indonesia_date($datetime, $monthNames)
    {
        if (!$datetime) {
            return '';
        }

        $timestamp = strtotime($datetime);
        return date('d', $timestamp) . ' ' . $monthNames[(int) date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
    }
}
?>
<section id="berita" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Kabar Desa</h2>
            <p class="text-gray-600 mt-3">Informasi dan berita terbaru seputar program, kegiatan, dan pembangunan desa.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if ($headline): ?>
            <!-- Fitur: Berita Terbaru (Headline) -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col md:flex-row mb-12 group cursor-pointer border-t-4 border-blue-800">
                <div class="md:w-1/2 h-64 md:h-auto overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-md z-10 shadow-sm">TERBARU</div>
                    <img src="<?= $headline['thumbnail'] ? base_url('uploads/berita/' . $headline['thumbnail']) : 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?q=80&w=2070&auto=format&fit=crop' ?>" alt="Headline Berita" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="md:w-1/2 p-8 flex flex-col justify-center">
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> <?= esc(format_indonesia_date($headline['created_at'], $monthNames)) ?></span>
                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs font-semibold"><?= esc($headline['kategori_nama'] ?? 'Berita') ?></span>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 mb-4 group-hover:text-green-600 transition-colors"><?= esc($headline['judul']) ?></h3>
                    <p class="text-gray-600 mb-6 line-clamp-3"><?= esc(mb_strimwidth(strip_tags($headline['konten']), 0, 180, '...')) ?></p>
                    <a href="<?= base_url('berita/' . $headline['slug']) ?>" class="text-blue-800 font-semibold hover:text-blue-900 flex items-center">
                        Baca Selengkapnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center mb-12 border border-gray-200">
                <p class="text-gray-500">Belum ada berita yang dipublikasikan saat ini. Silakan periksa kembali nanti.</p>
            </div>
        <?php endif; ?>

        <!-- Grid Berita Reguler -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php if (empty($cards)): ?>
                <div class="bg-white rounded-2xl shadow-md p-10 col-span-full text-center border border-gray-100">
                    <p class="text-gray-500">Belum ada berita tambahan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($cards as $item): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-gray-100 group">
                        <div class="h-48 overflow-hidden relative">
                            <img src="<?= $item['thumbnail'] ? base_url('uploads/berita/' . $item['thumbnail']) : 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=2070&auto=format&fit=crop' ?>" alt="<?= esc($item['judul']) ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 right-3 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded shadow"><?= esc($item['kategori_nama'] ?? 'Berita') ?></div>
                        </div>
                        <div class="p-6">
                            <div class="text-xs text-gray-500 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?= esc(format_indonesia_date($item['created_at'], $monthNames)) ?>
                            </div>
                            <h3 class="text-lg font-bold text-blue-900 mb-2 group-hover:text-blue-700 line-clamp-2"><?= esc($item['judul']) ?></h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?= esc(mb_strimwidth(strip_tags($item['konten']), 0, 120, '...')) ?></p>
                            <a href="<?= base_url('berita/' . $item['slug']) ?>" class="text-green-600 text-sm font-semibold hover:text-green-700">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Fitur: Pagination (gunakan $pager jika tersedia, atau fallback ke totalPages/currentPage) -->
        <div class="flex items-center justify-center space-x-2">
            <?php
                $baseUrl = base_url('berita');
                $query = $_GET;
                // Gunakan CodeIgniter Pager jika disediakan oleh controller
                if (isset($pager) && is_object($pager)) {
                    // Jika Pager disediakan, cetak link standar (controller bisa men-setup pager sesuai kebutuhan)
                    echo $pager->links();
                } elseif (isset($totalPages) && $totalPages > 1) {
                    $currentPage = max(1, (int)($_GET['page'] ?? 1));
                    // Previous button
                    $prevParams = $query; $prevParams['page'] = max(1, $currentPage - 1);
                    $prevDisabled = $currentPage <= 1;
            ?>
                    <a href="<?= $prevDisabled ? '#' : $baseUrl . '?' . http_build_query($prevParams) ?>" class="w-10 h-10 flex items-center justify-center rounded-full <?= $prevDisabled ? 'bg-white border border-gray-300 text-gray-300 cursor-not-allowed' : 'bg-white border border-gray-300 text-gray-500 hover:bg-blue-50 hover:text-blue-800' ?> transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
            <?php
                    // Range halaman sekitar current
                    $start = max(1, $currentPage - 2);
                    $end = min($totalPages, $currentPage + 2);
                    if ($start > 1) {
                        $pParams = $query; $pParams['page'] = 1;
                        echo '<a href="'. $baseUrl . '?' . http_build_query($pParams) . '" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-300 text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition-colors font-semibold">1</a>';
                        if ($start > 2) echo '<span class="text-gray-500">...</span>';
                    }
                    for ($p = $start; $p <= $end; $p++) {
                        $pParams = $query; $pParams['page'] = $p;
                        $active = $p == $currentPage;
                        ?>
                        <a href="<?= $baseUrl . '?' . http_build_query($pParams) ?>" class="w-10 h-10 flex items-center justify-center rounded-full <?= $active ? 'bg-blue-800 text-white font-semibold shadow-md' : 'bg-white border border-gray-300 text-gray-700 hover:bg-blue-50 hover:text-blue-800' ?> transition-colors"><?= $p ?></a>
                        <?php
                    }
                    if ($end < $totalPages) {
                        if ($end < $totalPages - 1) echo '<span class="text-gray-500">...</span>';
                        $pParams = $query; $pParams['page'] = $totalPages;
                        echo '<a href="'. $baseUrl . '?' . http_build_query($pParams) . '" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-300 text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition-colors font-semibold">'. $totalPages . '</a>';
                    }
                    // Next button
                    $nextParams = $query; $nextParams['page'] = min($totalPages, $currentPage + 1);
                    $nextDisabled = $currentPage >= $totalPages;
            ?>
                    <a href="<?= $nextDisabled ? '#' : $baseUrl . '?' . http_build_query($nextParams) ?>" class="w-10 h-10 flex items-center justify-center rounded-full <?= $nextDisabled ? 'bg-white border border-gray-300 text-gray-300 cursor-not-allowed' : 'bg-white border border-gray-300 text-gray-500 hover:bg-blue-50 hover:text-blue-800' ?> transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
            <?php
                } else {
                    // Jika tidak ada pager dan hanya satu halaman, tampilkan nothing / kosong agar layout tidak berubah
                    echo '';
                }
            ?>
        </div>

    </div>
</section>e