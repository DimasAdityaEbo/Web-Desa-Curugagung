<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Berita & Artikel</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola publikasi informasi dan kegiatan desa.</p>
        </div>
        <a href="<?= base_url('admin/berita/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Tulis Berita
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thumbnail</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul & Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($berita as $row): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['thumbnail']): ?>
                            <img src="<?= base_url('uploads/berita/' . $row['thumbnail']) ?>" class="h-12 w-20 rounded object-cover border">
                        <?php else: ?>
                            <div class="h-12 w-20 rounded bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900"><?= esc($row['judul']) ?></div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded font-medium"><?= esc($row['nama_kategori']) ?></span> &bull; 
                            Ditulis oleh <?= esc($row['penulis']) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['status'] == 'publish'): ?>
                            <span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Publish</span>
                        <?php else: ?>
                            <span class="px-2.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('admin/berita/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/berita/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Hapus berita ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($berita)): ?>
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada berita yang ditulis.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>