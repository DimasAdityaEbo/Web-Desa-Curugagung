<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Potensi Desa</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <main class="max-w-7xl mx-auto py-24 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Potensi Unggulan Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Menggali dan mengoptimalkan kekayaan alam serta kreativitas masyarakat untuk mewujudkan kemandirian ekonomi desa.</p>
        </div>

        <?php if (empty($potensi)): ?>
            <div class="bg-white rounded-3xl shadow-md p-12 text-center border border-gray-200">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data potensi desa</h3>
                <p class="text-gray-600">Silakan tambahkan data potensi melalui panel admin untuk menampilkan informasi ini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($potensi as $item): ?>
                    <a href="<?= base_url('potensi/' . ($item['id'] ?? '')) ?>" class="block bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-transform duration-300 border border-gray-100">
                        <div class="h-56 overflow-hidden relative">
                            <img src="<?= esc($item['foto'] ? base_url('uploads/potensi/' . $item['foto']) : 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop') ?>" alt="<?= esc($item['kategori'] ?? 'Potensi Desa') ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-blue-900 mb-2"><?= esc($item['kategori'] ?? 'Potensi Desa') ?></h3>
                            <p class="text-gray-600 text-sm mb-4"><?= esc(mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 120, '...')) ?></p>
                            <span class="text-green-600 font-semibold">Lihat Selengkapnya &rarr;</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>