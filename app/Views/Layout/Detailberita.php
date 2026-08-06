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

<!-- Halaman Detail Berita -->
<section id="detail-berita" class="bg-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Navigasi Breadcrumb / Tombol Kembali -->
        <a href="<?= base_url('/') ?>#berita" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-800 mb-8 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Home
        </a>

        <!-- Header Artikel -->
        <header class="mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase"><?= esc($berita['kategori_nama'] ?? 'Berita') ?></span>
                    <span class="text-gray-500 text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?= esc(format_indonesia_date($berita['created_at'])) ?>
                    </span>
                    <span class="text-gray-500 text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <?= esc($berita['penulis'] ?? 'Admin Desa') ?>
                    </span>
                </div>
            </div>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-blue-900 leading-tight mb-6">
                <?= esc($berita['judul'] ?? 'Berita Tidak Ditemukan') ?>
            </h1>
        </header>

        <!-- Gambar Utama Artikel -->
        <figure class="mb-10 rounded-2xl overflow-hidden shadow-md">
            <img src="<?= ! empty($berita['thumbnail']) ? base_url('uploads/berita/' . $berita['thumbnail']) : 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?q=80&w=2070&auto=format&fit=crop' ?>" alt="<?= esc($berita['judul'] ?? 'Berita') ?>" class="w-full h-[400px] md:h-[500px] object-cover">
            <?php if (! empty($berita['kategori_nama'])) : ?>
                <figcaption class="text-center text-sm text-gray-500 mt-3 italic">Kategori: <?= esc($berita['kategori_nama']) ?></figcaption>
            <?php endif; ?>
        </figure>

        <!-- Isi Konten Artikel -->
        <article class="prose prose-lg prose-blue max-w-none text-gray-700 leading-relaxed space-y-6">
            <?= $berita['konten'] ?? '<p>Konten berita tidak tersedia.</p>' ?>
        </article>

        <!-- Bagian Tag & Share (Opsional - Elemen Modern) -->
        <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex gap-2">
                <span class="text-sm font-semibold text-gray-700 mr-2">Tags:</span>
                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md text-xs hover:bg-gray-200 cursor-pointer"><?= esc($berita['kategori_nama'] ?? 'Berita') ?></span>
            </div>
        </div>

    </div>
</section>
