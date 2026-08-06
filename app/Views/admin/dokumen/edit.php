<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/dokumen') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Dokumen Publik</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <form action="<?= base_url('admin/dokumen/update/' . $dokumen['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Dokumen</label>
                <input type="text" name="judul" value="<?= esc($dokumen['judul']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Dokumen</label>
                <select name="kategori_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <?php foreach($kategori as $kat): ?>
                        <option value="<?= $kat['id'] ?>" <?= $dokumen['kategori_id'] == $kat['id'] ? 'selected' : '' ?>><?= esc($kat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti File PDF (Opsional)</label>
                <input type="file" name="file_pdf" accept=".pdf" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($dokumen['file_path']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($dokumen['file_path']) ?></div>
                <?php endif; ?>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Dokumen</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>