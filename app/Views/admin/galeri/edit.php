<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/galeri') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Media Galeri</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl" x-data="{ tipeMedia: '<?= $galeri['tipe'] ?>' }">
        <form action="<?= base_url('admin/galeri/update/' . $galeri['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul / Keterangan Media</label>
                <input type="text" name="judul" value="<?= esc($galeri['judul']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Media</label>
                    <select name="tipe" x-model="tipeMedia" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="foto">Foto</option>
                        <option value="video">Video (YouTube)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Galeri</label>
                    <select name="kategori_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Kategori</option>
                        <?php foreach($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>" <?= $galeri['kategori_id'] == $kat['id'] ? 'selected' : '' ?>><?= esc($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Input jika Tipe Foto -->
            <div class="mb-6" x-show="tipeMedia === 'foto'" x-transition>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti File Foto (Opsional)</label>
                <input type="file" name="file_foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($galeri['tipe'] == 'foto' && $galeri['file_path']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($galeri['file_path']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Input jika Tipe Video -->
            <div class="mb-6" x-show="tipeMedia === 'video'" x-transition>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link / URL YouTube</label>
                <input type="text" name="link_video" value="<?= $galeri['tipe'] == 'video' ? esc($galeri['file_path']) : '' ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Media</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>