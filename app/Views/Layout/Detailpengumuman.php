<section class="py-20 bg-slate-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?= esc(base_url('pengumuman')) ?>" class="inline-flex items-center text-sm font-semibold text-blue-800 hover:text-green-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke daftar pengumuman
        </a>

        <article class="mt-8 bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 md:px-10 py-8 border-b border-gray-100">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">
                        <i class="fas fa-bullhorn mr-2"></i>
                        Pengumuman resmi
                    </span>
                    <span class="text-sm text-gray-500">
                        <?= esc(! empty($pengumuman['created_at']) ? date('d F Y', strtotime($pengumuman['created_at'])) : '-') ?>
                    </span>
                </div>

                <h1 class="mt-6 text-3xl md:text-4xl font-bold text-blue-900 leading-tight">
                    <?= esc($pengumuman['judul'] ?? 'Pengumuman Desa') ?>
                </h1>
            </div>

            <div class="px-6 md:px-10 py-10">
                <div class="prose max-w-none prose-lg text-gray-700 leading-relaxed">
                    <?= nl2br(esc($pengumuman['isi'] ?? 'Informasi pengumuman belum tersedia.')) ?>
                </div>
            </div>
        </article>
    </div>
</section>
