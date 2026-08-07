<?php
$contactData = $contact ?? [];
$address = trim($contactData['alamat'] ?? '');
$email = trim($contactData['email'] ?? '');
$whatsapp = trim($contactData['whatsapp'] ?? '');
$facebook = trim($contactData['facebook'] ?? '');
$instagram = trim($contactData['instagram'] ?? '');
$youtube = trim($contactData['youtube'] ?? '');
$whatsappHref = '#';
if ($whatsapp !== '') {
    $digits = preg_replace('/[^0-9+]/', '', $whatsapp);
    if ($digits !== '') {
        $whatsappHref = 'https://wa.me/' . ltrim($digits, '+');
    }
}
?>

<footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div>
                <h3 class="text-lg font-semibold text-white">Desa Curugagung</h3>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    <?= esc($address !== '' ? $address : 'Alamat kantor desa belum tersedia.') ?>
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-white">Tautan Cepat</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="<?= esc(base_url()) ?>" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="<?= esc(base_url('pengumuman')) ?>" class="hover:text-white transition-colors">Pengumuman</a></li>
                    <li><a href="<?= esc(base_url('agenda')) ?>" class="hover:text-white transition-colors">Agenda</a></li>
                    <li><a href="#kontak" class="hover:text-white transition-colors">Kontak</a></li>
                    <li><a href="<?= esc(base_url('login')) ?>" class="hover:text-white transition-colors">Login</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-white">Hubungi Kami</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <?php if ($email !== ''): ?>
                        <li><a href="mailto:<?= esc($email) ?>" class="hover:text-white transition-colors"><?= esc($email) ?></a></li>
                    <?php endif; ?>
                    <?php if ($whatsapp !== ''): ?>
                        <li><a href="<?= esc($whatsappHref) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors"><?= esc($whatsapp) ?></a></li>
                    <?php endif; ?>
                    <li class="flex flex-wrap gap-3 pt-2">
                        <?php if ($facebook !== ''): ?>
                            <a href="<?= esc($facebook) ?>" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($instagram !== ''): ?>
                            <a href="<?= esc($instagram) ?>" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($youtube !== ''): ?>
                            <a href="<?= esc($youtube) ?>" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-slate-800 pt-6 text-center text-sm text-slate-500">
            © <?= date('Y') ?> Desa Curugagung. Semua hak cipta dilindungi.
        </div>
    </div>
</footer>
