<?php
$contactData = $contact ?? [];
$address = trim($contactData['alamat'] ?? '');
$mapsInput = trim($contactData['maps'] ?? '');
$email = trim($contactData['email'] ?? '');
$whatsapp = trim($contactData['whatsapp'] ?? '');
$facebook = trim($contactData['facebook'] ?? '');
$instagram = trim($contactData['instagram'] ?? '');
$youtube = trim($contactData['youtube'] ?? '');
$defaultMapsUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126938.83490333276!2d106.75965416297397!3d-6.155667290130613!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x100c5e82dd4b820!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid';

$mapsIframeHtml = '';
$mapsLink = '';
if ($mapsInput !== '') {
    if (stripos($mapsInput, '<iframe') !== false) {
        if (preg_match('/<iframe.*?<\/iframe>/is', $mapsInput, $m)) {
            $mapsIframeHtml = $m[0];
            if (preg_match('/src=["\']([^"\']+)["\']/i', $mapsIframeHtml, $sm)) {
                $mapsLink = $sm[1];
            }
        } elseif (preg_match('/src=["\']([^"\']+)["\']/i', $mapsInput, $sm2)) {
            $mapsLink = $sm2[1];
        }
    } else {
        $mapsIframeHtml = "<iframe src=\"" . esc($mapsInput) . "\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>";
        $mapsLink = $mapsInput;
    }
}

if (empty($mapsIframeHtml)) {
    $mapsIframeHtml = "<iframe src=\"" . esc($defaultMapsUrl) . "\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>";
}

$defaultMapsLink = preg_replace('#/embed#i', '', $defaultMapsUrl);
if (!empty($mapsLink)) {
    $mapsLink = preg_replace('#/embed#i', '', $mapsLink);
} else {
    $mapsLink = $defaultMapsLink;
}
$whatsappHref = '#';
if ($whatsapp !== '') {
    $digits = preg_replace('/[^0-9+]/', '', $whatsapp);
    if ($digits !== '') {
        $whatsappHref = 'https://wa.me/' . ltrim($digits, '+');
    }
}
?>

<!-- Section Kontak Desa -->
<section id="kontak" class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 py-24 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.2em] uppercase bg-teal-500/20 text-teal-300 border border-teal-500/30 mb-4">
                <i class="fas fa-headset mr-2"></i> Layanan Publik
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-white">Hubungi Kami</h2>
            <p class="text-slate-300 mt-3 max-w-2xl mx-auto">Kami siap melayani kebutuhan informasi dan administrasi Anda. Silakan hubungi atau kunjungi balai desa kami.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">
            <div class="flex flex-col justify-between space-y-6">
                <!-- Informas Kontak -->
                <div class="bg-white/5 backdrop-blur-md rounded-3xl p-8 border border-white/10 shadow-xl">
                    <h3 class="text-xl font-extrabold text-white mb-6 border-b border-white/10 pb-4 flex items-center">
                        <i class="fas fa-address-book text-teal-400 mr-3"></i> Informasi Kontak Kantor
                    </h3>

                    <ul class="space-y-6">
                        <li class="flex items-start">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white flex-shrink-0 shadow-md">
                                <i class="fas fa-map-marker-alt text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-bold text-teal-300 uppercase tracking-wider">Alamat Balai Desa</h4>
                                <p class="text-slate-200 mt-1 leading-relaxed text-sm">
                                    <?= nl2br(esc($address !== '' ? $address : 'Alamat belum tersedia.')) ?>
                                </p>
                            </div>
                        </li>

                        <?php if ($whatsapp !== ''): ?>
                            <li class="flex items-start">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white flex-shrink-0 shadow-md">
                                    <i class="fab fa-whatsapp text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-bold text-emerald-300 uppercase tracking-wider">WhatsApp Pelayanan</h4>
                                    <p class="text-slate-200 mt-1 text-sm"><a href="<?= esc($whatsappHref) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-teal-300 transition-colors font-bold"><?= esc($whatsapp) ?></a></p>
                                </div>
                            </li>
                        <?php endif; ?>

                        <?php if ($email !== ''): ?>
                            <li class="flex items-start">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white flex-shrink-0 shadow-md">
                                    <i class="fas fa-envelope text-lg"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-bold text-blue-300 uppercase tracking-wider">Email Resmi</h4>
                                    <p class="text-slate-200 mt-1 text-sm"><a href="mailto:<?= esc($email) ?>" class="hover:text-teal-300 transition-colors font-bold"><?= esc($email) ?></a></p>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Sosial Media -->
                <div class="bg-white/5 backdrop-blur-md rounded-3xl p-6 border border-white/10 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-extrabold text-white">Media Sosial Resmi</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Dapatkan kabar serta pengumuman terbaru.</p>
                    </div>

                    <div class="flex space-x-3">
                        <?php if ($facebook !== ''): ?>
                            <a href="<?= esc($facebook) ?>" target="_blank" rel="noopener noreferrer" class="w-11 h-11 bg-blue-600 text-white rounded-xl flex items-center justify-center hover:-translate-y-1 transition-all shadow">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instagram !== ''): ?>
                            <a href="<?= esc($instagram) ?>" target="_blank" rel="noopener noreferrer" class="w-11 h-11 bg-gradient-to-tr from-amber-400 via-rose-500 to-purple-600 text-white rounded-xl flex items-center justify-center hover:-translate-y-1 transition-all shadow">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($youtube !== ''): ?>
                            <a href="<?= esc($youtube) ?>" target="_blank" rel="noopener noreferrer" class="w-11 h-11 bg-rose-600 text-white rounded-xl flex items-center justify-center hover:-translate-y-1 transition-all shadow">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Map Container -->
            <div class="min-h-[380px] rounded-3xl overflow-hidden shadow-2xl border border-white/10 relative group">
                <a href="<?= esc($mapsLink) ?>" target="_blank" rel="noopener noreferrer" class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-10">
                    <span class="bg-teal-500 text-white px-5 py-2.5 rounded-full font-bold shadow-lg text-xs uppercase tracking-wider flex items-center">
                        <i class="fas fa-external-link-alt mr-2"></i> Buka Google Maps
                    </span>
                </a>
                <?= $mapsIframeHtml ?>
            </div>
        </div>
    </div>
</section>
