<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Destinasi Wisata</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola promosi potensi pariwisata dan tempat menarik di desa.</p>
        </div>
        <a href="<?= base_url('admin/wisata/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Tambah Wisata
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Wisata</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Buka / Tiket</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($wisata as $row): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($row['foto']): ?>
                            <img src="<?= base_url('uploads/wisata/' . $row['foto']) ?>" class="h-12 w-16 rounded object-cover border">
                        <?php else: ?>
                            <div class="h-12 w-16 rounded bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900"><?= esc($row['nama_wisata']) ?></div>
                        <div class="text-xs text-gray-500 mt-0.5 line-clamp-1"><?= esc($row['deskripsi']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-xs text-gray-800"><i class="far fa-clock mr-1 text-blue-500"></i><?= esc($row['jam_buka']) ?></div>
                        <div class="text-xs text-green-600 font-semibold mt-0.5"><i class="fas fa-ticket-alt mr-1"></i><?= esc($row['harga_tiket']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('admin/wisata/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/wisata/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Hapus destinasi wisata ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($wisata)): ?>
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada destinasi wisata yang terdaftar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>