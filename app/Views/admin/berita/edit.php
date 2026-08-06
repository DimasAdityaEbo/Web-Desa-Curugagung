<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/berita') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Berita</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <form action="<?= base_url('admin/berita/update/' . $berita['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Berita</label>
                <input type="text" name="judul" value="<?= esc($berita['judul']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="kategori_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>" <?= $berita['kategori_id'] == $kat['id'] ? 'selected' : '' ?>><?= esc($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status Publikasi</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="publish" <?= $berita['status'] == 'publish' ? 'selected' : '' ?>>Publish</option>
                        <option value="draft" <?= $berita['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Thumbnail (Opsional)</label>
                <input type="file" name="thumbnail" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($berita['thumbnail']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($berita['thumbnail']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Isi Konten Berita</label>
                <textarea name="konten" rows="10" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($berita['konten']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Berita</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>