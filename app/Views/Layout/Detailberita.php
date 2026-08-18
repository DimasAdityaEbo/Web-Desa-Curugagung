<?php
if (! function_exists('format_indonesia_date')) {
    function format_indonesia_date($datetime)
    {
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        if (!$datetime) {
            return '';
        }

        $timestamp = strtotime($datetime);
        return date('d', $timestamp) . ' ' . $monthNames[(int) date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
    }
}
?>

<!-- Hero Detail Berita -->
<section class="relative h-[50vh] md:h-[60vh] overflow-hidden bg-slate-950">
    <img
        src="<?= ! empty($berita['thumbnail']) ? base_url('uploads/berita/' . $berita['thumbnail']) : 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?q=80&w=2070&auto=format&fit=crop' ?>"
        alt="<?= esc($berita['judul'] ?? 'Berita') ?>"
        class="w-full h-full object-cover"
    >
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>
    
    <div class="absolute inset-0 z-10 flex flex-col justify-end">
        <div class="max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12">
            <a href="<?= base_url('/') ?>#berita" class="inline-flex items-center text-xs font-bold text-white/80 hover:text-white transition-colors backdrop-blur-md bg-white/10 px-4 py-2 rounded-full border border-white/20 mb-6">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
            
            <div class="flex items-center gap-3 flex-wrap mb-4">
                <span class="bg-teal-500 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow">
                    <?= esc($berita['kategori_nama'] ?? 'Berita') ?>
                </span>
                <span class="text-slate-300 text-xs font-medium flex items-center">
                    <i class="far fa-calendar-alt mr-1.5 text-teal-400"></i>
                    <?= esc(format_indonesia_date($berita['created_at'])) ?>
                </span>
                <span class="text-slate-300 text-xs font-medium flex items-center">
                    <i class="far fa-user mr-1.5 text-teal-400"></i>
                    <?= esc($berita['penulis'] ?? 'Admin Desa') ?>
                </span>
            </div>

            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                <?= esc($berita['judul'] ?? 'Berita Desa') ?>
            </h1>
        </div>
    </div>
</section>

<!-- Content Detail Berita -->
<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20 pb-24">
    <article class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 md:p-12">
        <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-relaxed">
            <?= $berita['konten'] ?? '<p class="text-slate-400 italic">Konten berita tidak tersedia.</p>' ?>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori:</span>
                <span class="bg-teal-50 text-teal-700 px-3 py-1 rounded-full text-xs font-bold border border-teal-200"><?= esc($berita['kategori_nama'] ?? 'Berita') ?></span>
            </div>
            <a href="<?= base_url('home') ?>#berita" class="inline-flex items-center text-sm font-bold text-teal-600 hover:text-teal-700">
                Lihat Berita Lainnya <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </article>
</main>
