<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/wisata') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Destinasi Wisata</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <form action="<?= base_url('admin/wisata/update/' . $wisata['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Wisata</label>
                <input type="text" name="nama_wisata" value="<?= esc($wisata['nama_wisata']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Buka</label>
                    <input type="text" name="jam_buka" value="<?= esc($wisata['jam_buka']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Tiket Masuk</label>
                    <input type="text" name="harga_tiket" value="<?= esc($wisata['harga_tiket']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($wisata['foto']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($wisata['foto']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Google Maps (Embed / URL)</label>
                <textarea name="link_gmaps" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($wisata['link_gmaps']) ?></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($wisata['deskripsi']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Destinasi</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>