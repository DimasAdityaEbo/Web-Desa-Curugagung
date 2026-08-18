<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pengumuman['judul'] ?? 'Pengumuman Desa') ?> - <?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('logo-desa.jpg') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <?= view('Layout/Navbar', ['settings' => $settings ?? []]) ?>

    <?= view('Layout/Detailpengumuman', ['pengumuman' => $pengumuman ?? []]) ?>

    <?= view('Layout/Footer', ['settings' => $settings ?? []]) ?>

</body>
</html>
