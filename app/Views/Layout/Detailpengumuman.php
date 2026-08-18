<!-- Hero Section Detail Pengumuman -->
<section class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 pt-32 pb-20 text-white relative">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="<?= esc(base_url('pengumuman')) ?>" class="inline-flex items-center text-xs font-bold text-teal-300 hover:text-teal-200 transition-colors backdrop-blur-md bg-white/10 px-4 py-2 rounded-full border border-white/20 mb-8">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Pengumuman
        </a>

        <div class="flex items-center gap-3 mb-4">
            <span class="inline-flex items-center rounded-full bg-teal-500/20 text-teal-300 px-3.5 py-1 text-xs font-bold uppercase tracking-wider border border-teal-500/30">
                <i class="fas fa-bullhorn mr-2"></i> Pengumuman Resmi
            </span>
            <span class="text-xs text-slate-300 font-medium">
                <i class="far fa-calendar-alt mr-1 text-teal-400"></i>
                <?= esc(! empty($pengumuman['created_at']) ? date('d F Y', strtotime($pengumuman['created_at'])) : '-') ?>
            </span>
        </div>

        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
            <?= esc($pengumuman['judul'] ?? 'Pengumuman Desa') ?>
        </h1>
    </div>
</section>

<!-- Content Detail Pengumuman -->
<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 pb-24">
    <article class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 md:p-12">
        <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-relaxed">
            <?= nl2br(esc($pengumuman['isi'] ?? 'Informasi pengumuman belum tersedia.')) ?>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400">Pemerintah Desa Curugagung</span>
            <a href="<?= base_url('pengumuman') ?>" class="inline-flex items-center text-sm font-bold text-teal-600 hover:text-teal-700">
                Semua Pengumuman <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </article>
</main>
