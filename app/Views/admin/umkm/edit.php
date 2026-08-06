<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/umkm') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Data UMKM</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <form action="<?= base_url('admin/umkm/update/' . $umkm['id']) ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Usaha</label>
                    <input type="text" name="nama_usaha" value="<?= esc($umkm['nama_usaha']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pemilik</label>
                    <input type="text" name="pemilik" value="<?= esc($umkm['pemilik']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk / Jasa</label>
                    <input type="text" name="produk" value="<?= esc($umkm['produk']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kontak (WhatsApp)</label>
                    <input type="text" name="kontak" value="<?= esc($umkm['kontak']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <?php if($umkm['foto']): ?>
                    <div class="mt-2 text-sm text-gray-500">File aktif: <?= esc($umkm['foto']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi / Alamat Usaha</label>
                <input type="text" name="lokasi" value="<?= esc($umkm['lokasi']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Usaha</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($umkm['deskripsi']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Update Data UMKM</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>