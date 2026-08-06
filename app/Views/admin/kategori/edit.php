<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/kategori') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Kategori</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
        <form action="<?= base_url('admin/kategori/update/' . $kategori['id']) ?>" method="POST" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="<?= esc($kategori['nama_kategori']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Peruntukan Tipe</label>
                <select name="tipe" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="berita" <?= $kategori['tipe'] == 'berita' ? 'selected' : '' ?>>Berita</option>
                    <option value="dokumen" <?= $kategori['tipe'] == 'dokumen' ? 'selected' : '' ?>>Dokumen Publik</option>
                    <option value="galeri" <?= $kategori['tipe'] == 'galeri' ? 'selected' : '' ?>>Galeri</option>
                </select>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Kategori</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>