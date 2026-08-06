<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/pengumuman') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Pengumuman</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <form action="<?= base_url('admin/pengumuman/update/' . $pengumuman['id']) ?>" method="POST" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Pengumuman</label>
                <input type="text" name="judul" value="<?= esc($pengumuman['judul']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Isi Pengumuman</label>
                <textarea name="isi" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($pengumuman['isi']) ?></textarea>
            </div>

            <div class="mb-6 border border-gray-200 rounded-lg p-4 bg-gray-50">
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="is_active" value="1" <?= $pengumuman['is_active'] ? 'checked' : '' ?> class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-900">Aktifkan dan tampilkan langsung di website publik</span>
                </label>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Pengumuman</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>