<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($potensi['kategori'] ?? 'Detail Potensi') ?> - Potensi Desa</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <main class="max-w-4xl mx-auto py-24 px-4 sm:px-6 lg:px-8">
        <a href="<?= base_url('/') ?>#potensi" class="inline-flex items-center text-sm text-blue-700 hover:underline mb-6"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali ke Potensi</a>

        <article class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
            <div class="h-80 w-full overflow-hidden relative">
                <img src="<?= esc($potensi['foto'] ? base_url('uploads/potensi/' . $potensi['foto']) : 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1974&auto=format&fit=crop') ?>" alt="<?= esc($potensi['kategori'] ?? 'Potensi Desa') ?>" class="w-full h-full object-cover">
            </div>
            <div class="p-8">
                <h1 class="text-2xl font-bold text-blue-900 mb-3"><?= esc($potensi['kategori'] ?? 'Potensi Desa') ?></h1>
                <div class="prose max-w-none text-gray-700">
                    <?= $potensi['deskripsi'] ?? '' ?>
                </div>
            </div>
        </article>
    </main>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>
</body>
</html>