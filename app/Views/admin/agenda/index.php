<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Agenda Kegiatan</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola jadwal kegiatan resmi dan acara kemasyarakatan di desa.</p>
        </div>
        <a href="<?= base_url('admin/agenda/new') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i> Tambah Agenda
        </a>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kegiatan & Lokasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Mulai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Selesai</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($agenda as $row): ?>
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900"><?= esc($row['nama_kegiatan']) ?></div>
                        <div class="text-xs text-gray-500 mt-0.5"><i class="fas fa-map-marker-alt text-red-500 mr-1"></i><?= esc($row['lokasi']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <?= date('d M Y, H:i', strtotime($row['tgl_mulai'])) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <?= date('d M Y, H:i', strtotime($row['tgl_selesai'])) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="<?= base_url('admin/agenda/edit/' . $row['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/agenda/delete/' . $row['id']) ?>" method="POST" class="inline-block swal-delete" data-message="Hapus agenda ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($agenda)): ?>
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada agenda kegiatan yang terdaftar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>