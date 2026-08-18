<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Perangkat Desa</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola data aparatur dan struktur organisasi desa.</p>
        </div>
        <a href="<?= base_url('admin/aparatur/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Tambah Data
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Jabatan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan Tampil</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($aparatur as $row): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['foto']): ?>
                            <img src="<?= base_url('uploads/aparatur/' . $row['foto']) ?>" class="h-12 w-12 rounded-full object-cover border">
                        <?php else: ?>
                            <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-400"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">
                            <?= esc($row['nama']) ?> 
                            <?php if($row['is_kades']): ?>
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Kades</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-sm text-gray-500"><?= esc($row['jabatan']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                        <?= esc($row['periode'] ?? 'Periode Saat Ini') ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                        <?= esc($row['urutan']) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('admin/aparatur/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <!-- Form Delete -->
                        <form action="<?= base_url('admin/aparatur/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Apakah Anda yakin ingin menghapus data ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($aparatur)): ?>
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data perangkat desa.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>