<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">Ringkasan data Sistem Informasi Desa</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Berita -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Berita</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalBerita) ?></h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                    <i class="fas fa-newspaper text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengunjung -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pengunjung</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalPengunjung) ?></h3>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total UMKM -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total UMKM</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalUmkm) ?></h3>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                    <i class="fas fa-store text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Wisata -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Wisata</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalWisata) ?></h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                    <i class="fas fa-map-marked-alt text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Galeri -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Galeri</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalGaleri) ?></h3>
                </div>
                <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center text-pink-600">
                    <i class="fas fa-images text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Dokumen -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Dokumen</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($totalDokumen) ?></h3>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center text-orange-600">
                    <i class="fas fa-file-pdf text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Grafik Pengunjung (Top Berita berdasarkan views)</h2>
            <canvas id="visitorsChart" height="140"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Berita Terbaru</h2>
            <?php if(empty($latestBerita)): ?>
                <div class="text-center py-10 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                    <p>Belum ada berita yang dipublikasikan.</p>
                </div>
            <?php else: ?>
                <ul class="space-y-3">
                    <?php foreach($latestBerita as $b): ?>
                        <li class="flex items-start">
                            <div class="flex-1">
                                <a href="<?= base_url('admin/berita/edit/'.$b['id']) ?>" class="text-sm font-semibold text-gray-800 hover:underline"><?= esc($b['judul']) ?></a>
                                <div class="text-xs text-gray-500"><?= date('d M Y', strtotime($b['created_at'])) ?> — <?= number_format($b['views'] ?? 0) ?> views</div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <!-- include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('visitorsChart').getContext('2d');
        const labels = <?= json_encode(array_map(fn($b) => mb_strimwidth($b['judul'], 0, 30, '...'), $topBerita)) ?>;
        const data = <?= json_encode(array_map(fn($b) => (int) ($b['views'] ?? 0), $topBerita)) ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Views',
                    data: data,
                    backgroundColor: 'rgba(59,130,246,0.8)'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>

<?= $this->endSection() ?>