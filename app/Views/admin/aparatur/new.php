<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <a href="<?= base_url('admin/aparatur') ?>" class="text-blue-600 text-sm hover:underline"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Tambah Perangkat Desa</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <form action="<?= base_url('admin/aparatur/create') ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8" x-data="{ isKades: false }">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
                    <input type="text" name="jabatan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Sekretaris Desa">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="99" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Angka kecil tampil lebih dulu (Kepala Desa disarankan angka 1).</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Periode</label>
                    <input type="text" name="periode" value="Periode Saat Ini" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 2021-2026">
                    <p class="text-xs text-gray-500 mt-1">Gunakan label periode seperti 2021-2026.</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6 border border-gray-200 rounded-lg p-4 bg-gray-50">
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="is_kades" value="1" x-model="isKades" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-900">Tandai sebagai Kepala Desa</span>
                </label>
            </div>

            <div class="mb-6" x-show="isKades" x-transition>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sambutan Kepala Desa</label>
                <textarea name="sambutan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Tuliskan kata sambutan singkat..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Sambutan ini akan ditampilkan di bagian Hero / Sambutan di halaman depan website.</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors"><i class="fas fa-save mr-2"></i> Simpan Data</button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>