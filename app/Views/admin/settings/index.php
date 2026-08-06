<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan Website & Desa</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola identitas desa, informasi kontak, dan konfigurasi global sistem.</p>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <form action="<?= base_url('admin/settings/update') ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            <?= csrf_field() ?>
            
            <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Identitas Utama</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Desa</label>
                    <input type="text" name="nama_desa" value="<?= esc($settings['nama_desa'] ?? '') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul / Nama Website</label>
                    <input type="text" name="nama_website" value="<?= esc($settings['nama_website'] ?? '') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <h2 class="text-lg font-semibold text-gray-800 mb-4 pt-4 pb-2 border-b border-gray-100">Informasi Kontak & Lokasi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Resmi Desa</label>
                    <input type="email" name="email_desa" value="<?= esc($settings['email_desa'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="telepon_desa" value="<?= esc($settings['telepon_desa'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Motto Desa</label>
                <textarea name="motto_desa" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Sejahtera, Aman, Mandiri, Berbudaya"><?= esc($settings['motto_desa'] ?? '') ?></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Banner Desa</label>
                <input type="file" name="banner_desa" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <?php if (!empty($settings['banner_desa'])): ?>
                    <div class="mt-3">
                        <img src="<?= base_url($settings['banner_desa']) ?>" alt="Banner Desa" class="h-32 rounded-lg border border-gray-200 object-cover">
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Kantor Desa</label>
                <textarea name="alamat_desa" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= esc($settings['alamat_desa'] ?? '') ?></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Google Maps (Embed HTML iframe)</label>
                <textarea name="google_maps" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Tempelkan kode iframe Google Maps di sini..."><?= esc($settings['google_maps'] ?? '') ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors shadow-sm">
                    <i class="fas fa-save mr-2"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>