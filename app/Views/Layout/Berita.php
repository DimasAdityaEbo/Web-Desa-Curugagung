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
<section id="berita" class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Judul -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-newspaper mr-2"></i> Informasi Terkini
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Kabar Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Informasi dan berita terbaru seputar program, kegiatan, dan pembangunan desa.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if ($headline): ?>
            <!-- Fitur: Berita Utama (Headline) -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row mb-12 group border border-slate-100 hover:shadow-2xl transition-all duration-300">
                <div class="lg:w-1/2 h-72 lg:h-auto overflow-hidden relative bg-slate-900">
                    <div class="absolute top-4 left-4 bg-rose-600 text-white text-xs font-extrabold px-3 py-1 rounded-full z-10 shadow uppercase tracking-wider">
                        <i class="fas fa-fire mr-1"></i> Terbaru
                    </div>
                    <img src="<?= $headline['thumbnail'] ? base_url('uploads/berita/' . $headline['thumbnail']) : 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?q=80&w=2070&auto=format&fit=crop' ?>" alt="Headline Berita" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                    <div class="flex items-center text-xs font-semibold text-slate-400 mb-4 space-x-3">
                        <span class="bg-teal-50 text-teal-700 px-3 py-1 rounded-full border border-teal-200 uppercase tracking-wider"><?= esc($headline['kategori_nama'] ?? 'Berita') ?></span>
                        <span class="flex items-center"><i class="far fa-calendar-alt mr-1.5 text-teal-500"></i> <?= esc(format_indonesia_date($headline['created_at'], $monthNames)) ?></span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-blue-900 mb-4 group-hover:text-teal-600 transition-colors leading-tight"><?= esc($headline['judul']) ?></h3>
                    <p class="text-slate-600 mb-6 line-clamp-3 leading-relaxed text-sm sm:text-base"><?= esc(mb_strimwidth(strip_tags($headline['konten']), 0, 180, '...')) ?></p>
                    <a href="<?= base_url('berita/' . $headline['slug']) ?>" class="inline-flex items-center font-bold text-teal-600 hover:text-teal-700 text-sm">
                        Baca Selengkapnya 
                        <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl shadow-sm p-12 text-center mb-12 border border-slate-200">
                <p class="text-slate-500">Belum ada berita yang dipublikasikan saat ini.</p>
            </div>
        <?php endif; ?>

        <!-- Grid Berita Reguler -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php if (!empty($cards)): ?>
                <?php foreach ($cards as $item): ?>
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 border border-slate-100 group flex flex-col">
                        <div class="h-52 overflow-hidden relative">
                            <img src="<?= $item['thumbnail'] ? base_url('uploads/berita/' . $item['thumbnail']) : 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=2070&auto=format&fit=crop' ?>" alt="<?= esc($item['judul']) ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute top-3 right-3 bg-slate-900/80 backdrop-blur-sm text-white text-xs font-bold px-2.5 py-1 rounded-full shadow"><?= esc($item['kategori_nama'] ?? 'Berita') ?></div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="text-xs font-semibold text-slate-400 mb-2 flex items-center">
                                    <i class="far fa-clock mr-1.5 text-teal-500"></i> <?= esc(format_indonesia_date($item['created_at'], $monthNames)) ?>
                                </div>
                                <h3 class="text-lg font-bold text-blue-900 mb-2 group-hover:text-teal-600 transition-colors line-clamp-2"><?= esc($item['judul']) ?></h3>
                                <p class="text-slate-600 text-sm mb-4 line-clamp-2 leading-relaxed"><?= esc(mb_strimwidth(strip_tags($item['konten']), 0, 120, '...')) ?></p>
                            </div>
                            <div class="pt-4 border-t border-slate-100">
                                <a href="<?= base_url('berita/' . $item['slug']) ?>" class="inline-flex items-center text-sm font-semibold text-teal-600 group-hover:text-teal-700">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</section>