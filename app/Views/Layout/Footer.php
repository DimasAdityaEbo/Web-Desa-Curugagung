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

<footer class="bg-slate-950 text-slate-400 py-16 border-t border-slate-900 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <!-- Brand Column -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="font-extrabold text-xl text-white tracking-tight"><?= esc($settings['nama_desa'] ?? 'Desa Curugagung') ?></span>
                </div>
                <p class="text-xs leading-relaxed text-slate-400 mb-6">
                    <?= esc($address !== '' ? $address : 'Balai Desa Curugagung, Kabupaten Subang, Jawa Barat.') ?>
                </p>
                <div class="flex space-x-3">
                    <?php if ($facebook !== ''): ?>
                        <a href="<?= esc($facebook) ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:border-teal-500 transition-all"><i class="fab fa-facebook-f text-sm"></i></a>
                    <?php endif; ?>
                    <?php if ($instagram !== ''): ?>
                        <a href="<?= esc($instagram) ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:border-teal-500 transition-all"><i class="fab fa-instagram text-sm"></i></a>
                    <?php endif; ?>
                    <?php if ($youtube !== ''): ?>
                        <a href="<?= esc($youtube) ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:border-teal-500 transition-all"><i class="fab fa-youtube text-sm"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tautan Cepat -->
            <div>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-teal-500 pl-3">Tautan Cepat</h3>
                <ul class="space-y-2.5 text-xs font-semibold">
                    <li><a href="<?= esc(base_url('home')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Beranda</a></li>
                    <li><a href="<?= esc(base_url('wisata')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Wisata Desa</a></li>
                    <li><a href="<?= esc(base_url('potensi')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Potensi Desa</a></li>
                    <li><a href="<?= esc(base_url('umkm')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Produk UMKM</a></li>
                </ul>
            </div>

            <!-- Informasi Publik -->
            <div>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-teal-500 pl-3">Informasi Publik</h3>
                <ul class="space-y-2.5 text-xs font-semibold">
                    <li><a href="<?= esc(base_url('pengumuman')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Pengumuman Resmi</a></li>
                    <li><a href="<?= esc(base_url('agenda')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Agenda Kegiatan</a></li>
                    <li><a href="#dokumen" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Dokumen Publik</a></li>
                    <li><a href="<?= esc(base_url('login')) ?>" class="hover:text-teal-400 transition-colors flex items-center gap-1.5"><i class="fas fa-chevron-right text-[10px] text-teal-500"></i> Portal CMS Admin</a></li>
                </ul>
            </div>

            <!-- Kontak Kantor -->
            <div>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-teal-500 pl-3">Layanan Warga</h3>
                <ul class="space-y-3 text-xs">
                    <?php if ($whatsapp !== ''): ?>
                        <li class="flex items-center gap-2.5">
                            <i class="fab fa-whatsapp text-teal-400 text-base"></i>
                            <a href="<?= esc($whatsappHref) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors font-medium"><?= esc($whatsapp) ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if ($email !== ''): ?>
                        <li class="flex items-center gap-2.5">
                            <i class="far fa-envelope text-teal-400 text-base"></i>
                            <a href="mailto:<?= esc($email) ?>" class="hover:text-white transition-colors font-medium"><?= esc($email) ?></a>
                        </li>
                    <?php endif; ?>
                    <li class="flex items-center gap-2.5">
                        <i class="fas fa-clock text-teal-400 text-base"></i>
                        <span>Senin - Jumat: 08.00 - 15.30 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-900 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>© <?= date('Y') ?> Kelompok 20 KKNM Universitas Subang.</p>
            <p class="text-slate-600">Dikembangkan untuk Pelayanan Publik Berkelanjutan</p>
        </div>
    </div>
</footer>