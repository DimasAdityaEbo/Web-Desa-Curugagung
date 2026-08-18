<?php
$galeriItems = $galeri ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=2070&auto=format&fit=crop';
?>

<!-- Section Galeri Desa -->
<section id="galeri" class="bg-white py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-camera-retro mr-2"></i> Dokumentasi Kegiatan
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Galeri Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Dokumentasi kegiatan, keindahan alam, dan momen-momen penting di desa kami.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php if (empty($galeriItems)): ?>
            <div class="bg-slate-50 rounded-3xl p-12 text-center border border-slate-200">
                <div class="w-16 h-16 bg-teal-50 text-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-images"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-900 mb-2">Belum Ada Data Galeri</h3>
                <p class="text-slate-500">Silakan tambahkan foto atau video galeri melalui panel admin agar dapat ditampilkan di sini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($galeriItems as $item): ?>
                    <?php
                        $type = strtolower(trim($item['tipe'] ?? 'foto'));
                        $isVideo = $type === 'video';
                        $filePath = trim($item['file_path'] ?? '');

                        if ($filePath === '') {
                            $mediaUrl = $placeholderImage;
                        } elseif (preg_match('/^https?:\/\//i', $filePath)) {
                            $mediaUrl = $filePath;
                        } else {
                            $mediaUrl = base_url('uploads/galeri/' . $filePath);
                        }

                        $thumbnailUrl = $mediaUrl;
                        $caption = $item['judul'] ?? ($isVideo ? 'Video Galeri' : 'Foto Galeri');

                        if ($isVideo && preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{11})/i', $filePath, $matches)) {
                            $thumbnailUrl = 'https://img.youtube.com/vi/' . $matches[1] . '/hqdefault.jpg';
                        } elseif ($isVideo && ! preg_match('/^https?:\/\//i', $filePath) && ! preg_match('/\.(mp4|webm|ogg)$/i', $filePath)) {
                            $thumbnailUrl = $placeholderImage;
                        }
                    ?>
                    <div class="relative group cursor-pointer rounded-2xl overflow-hidden shadow-md hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 border border-slate-100 bg-slate-900" onclick="openLightbox('<?= esc($isVideo ? 'video' : 'foto') ?>', '<?= esc($mediaUrl) ?>', '<?= esc($caption) ?>')">
                        <img src="<?= esc($thumbnailUrl) ?>" alt="<?= esc($caption) ?>" class="w-full h-64 object-cover transition-transform duration-700 group-hover:scale-110">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>

                        <?php if ($isVideo): ?>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-14 h-14 rounded-full bg-teal-500/90 text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-play text-lg ml-1"></i>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-teal-500/80 text-white mb-1.5">
                                <?= esc($isVideo ? 'Video' : 'Foto') ?>
                            </span>
                            <h3 class="text-sm font-bold leading-snug line-clamp-2"><?= esc($caption) ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 z-[100] hidden bg-slate-950/95 backdrop-blur-md items-center justify-center p-4 transition-opacity duration-300 opacity-0">
    <button onclick="closeLightbox()" class="absolute top-6 right-6 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full p-3 transition-all z-50 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <div class="relative w-full max-w-5xl max-h-[85vh] flex flex-col items-center justify-center">
        <img id="lightbox-img" src="" class="hidden max-h-[80vh] w-auto object-contain rounded-2xl shadow-2xl">
        <iframe id="lightbox-video" class="hidden w-full aspect-video rounded-2xl shadow-2xl" src="" title="Video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        <video id="lightbox-video-file" class="hidden max-h-[80vh] w-full rounded-2xl shadow-2xl" controls playsinline></video>
        <p id="lightbox-caption" class="text-white text-base font-bold mt-4 text-center tracking-wide bg-slate-900/60 px-6 py-2 rounded-full border border-white/10"></p>
    </div>
</div>

<script>
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxVideo = document.getElementById('lightbox-video');
    const lightboxVideoFile = document.getElementById('lightbox-video-file');
    const lightboxCaption = document.getElementById('lightbox-caption');

    function openLightbox(type, url, caption) {
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        setTimeout(() => lightbox.classList.remove('opacity-0'), 10);
        lightboxCaption.innerText = caption;

        lightboxImg.classList.add('hidden');
        lightboxVideo.classList.add('hidden');
        lightboxVideoFile.classList.add('hidden');
        lightboxVideo.src = '';
        lightboxVideoFile.src = '';

        if (type === 'foto') {
            lightboxImg.src = url;
            lightboxImg.classList.remove('hidden');
        } else if (type === 'video') {
            if (/youtube\.com|youtu\.be/i.test(url)) {
                let embedUrl = url;
                const matches = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{11})/i);
                if (matches) {
                    embedUrl = 'https://www.youtube.com/embed/' + matches[1] + '?autoplay=1';
                }
                lightboxVideo.src = embedUrl;
                lightboxVideo.classList.remove('hidden');
            } else {
                lightboxVideoFile.src = url;
                lightboxVideoFile.classList.remove('hidden');
                lightboxVideoFile.play();
            }
        }
    }

    function closeLightbox() {
        lightbox.classList.add('opacity-0');
        setTimeout(() => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            lightboxVideo.src = '';
            lightboxVideoFile.src = '';
        }, 300);
    }
</script>
