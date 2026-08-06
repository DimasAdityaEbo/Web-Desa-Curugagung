<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Galeri Desa</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola arsip dokumentasi foto kegiatan dan video publikasi.</p>
        </div>
        <a href="<?= base_url('admin/galeri/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Tambah Media
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul & Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Media</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($galeri as $row): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['tipe'] == 'foto'): ?>
                            <img src="<?= base_url('uploads/galeri/' . $row['file_path']) ?>" class="h-12 w-16 rounded object-cover border">
                        <?php else: ?>
                            <div class="h-12 w-16 rounded bg-red-100 flex items-center justify-center text-red-600"><i class="fab fa-youtube text-xl"></i></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900"><?= esc($row['judul']) ?></div>
                        <div class="text-xs text-gray-500 mt-0.5">Kategori: <?= esc($row['nama_kategori'] ?? 'Umum') ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['tipe'] == 'foto'): ?>
                            <span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Foto</span>
                        <?php else: ?>
                            <span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Video</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('admin/galeri/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/galeri/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Hapus media ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($galeri)): ?>
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada media galeri yang diunggah.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>