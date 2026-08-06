<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kontak Desa</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola informasi kontak publik desa.</p>
        </div>
        <?php if (empty($contact)): ?>
            <a href="<?= base_url('admin/contact/create') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i> Tambah Data
            </a>
        <?php else: ?>
            <a href="<?= base_url('admin/contact/edit/' . $contact['id']) ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i> Edit Data
            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-6">
        <?php if (!empty($contact)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Alamat</h2>
                    <p class="text-gray-600"><?= esc($contact['alamat'] ?? '-') ?></p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Maps</h2>
                    <div class="text-gray-600 whitespace-pre-wrap"><?= esc($contact['maps'] ?? '-') ?></div>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Email</h2>
                    <p class="text-gray-600"><?= esc($contact['email'] ?? '-') ?></p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">WhatsApp</h2>
                    <p class="text-gray-600"><?= esc($contact['whatsapp'] ?? '-') ?></p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Facebook</h2>
                    <p class="text-gray-600"><?= esc($contact['facebook'] ?? '-') ?></p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Instagram</h2>
                    <p class="text-gray-600"><?= esc($contact['instagram'] ?? '-') ?></p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">YouTube</h2>
                    <p class="text-gray-600"><?= esc($contact['youtube'] ?? '-') ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center text-gray-500 py-10">Belum ada data kontak. Silakan tambahkan data kontak desa.</div>
        <?php endif; ?>
    </div>
<?= $this->endSection() ?>