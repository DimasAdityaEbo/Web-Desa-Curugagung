<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Statistik Desa</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola data angka kependudukan dan demografi wilayah desa secara dinamis.</p>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <form action="<?= base_url('admin/statistik/update') ?>" method="POST">
            <?= csrf_field() ?>
            
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Statistik</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ikon (FontAwesome)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai / Angka</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach($statistik as $row): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                            <input type="text" name="nama_statistik[]" value="<?= esc($row['nama_statistik']) ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm font-medium text-gray-900">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap w-48">
                            <input type="text" name="icon[]" value="<?= esc($row['icon']) ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm font-mono text-gray-600">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap w-40">
                            <input type="number" name="nilai[]" value="<?= esc($row['nilai']) ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm font-bold text-blue-600">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan Statistik
                </button>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>