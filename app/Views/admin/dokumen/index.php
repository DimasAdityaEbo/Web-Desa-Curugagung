<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dokumen Publik</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola arsip peraturan desa, APBDes, dan transparansi dokumen publik.</p>
        </div>
        <a href="<?= base_url('admin/dokumen/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Unggah Dokumen
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Dokumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total Unduhan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($dokumen as $row): ?>
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 flex items-center">
                            <i class="fas fa-file-pdf text-red-500 mr-2 text-lg"></i>
                            <?= esc($row['judul']) ?>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 font-mono"><?= esc($row['file_path']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?= esc($row['nama_kategori']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 font-semibold">
                        <?= esc($row['total_download']) ?> kali
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('uploads/dokumen/' . $row['file_path']) ?>" target="_blank" class="text-green-600 hover:text-green-900 mr-3" title="Unduh / Lihat"><i class="fas fa-download"></i></a>
                        <a href="<?= base_url('admin/dokumen/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/dokumen/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Hapus dokumen ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($dokumen)): ?>
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada dokumen publik yang diunggah.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>