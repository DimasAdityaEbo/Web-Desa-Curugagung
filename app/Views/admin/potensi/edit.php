<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/potensi') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Potensi Desa</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <form action="<?= base_url('admin/potensi/update/' . $potensi['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sektor / Kategori Potensi</label>
                <input type="text" name="kategori" value="<?= esc($potensi['kategori']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($potensi['foto']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($potensi['foto']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($potensi['deskripsi']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Potensi</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>