<?php
$galeriItems = $galeri ?? [];
$placeholderImage = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=2070&auto=format&fit=crop';
?>

<!-- Section Galeri Desa -->
<section id="galeri" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Galeri Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Dokumentasi kegiatan, keindahan alam, dan momen-momen penting di desa yang dapat dilihat secara langsung di halaman ini.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php if (empty($galeriItems)): ?>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-12 text-center">
                <h3 class="text-xl font-semibold text-blue-900 mb-3">Belum ada data galeri</h3>
                <p class="text-gray-600">Silakan tambahkan foto atau video galeri melalui panel admin agar dapat ditampilkan di beranda.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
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
                    <div class="relative group cursor-pointer rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300" onclick="openLightbox('<?= esc($isVideo ? 'video' : 'foto') ?>', '<?= esc($mediaUrl) ?>', '<?= esc($caption) ?>')">
                        <img src="<?= esc($thumbnailUrl) ?>" alt="<?= esc($caption) ?>" class="w-full h-64 object-cover transition-transform duration-700 group-hover:scale-110">

                        <?php if ($isVideo): ?>
                            <div class="absolute inset-0 bg-black/30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-white/90 text-blue-900 shadow-lg">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="absolute bottom-4 left-4 right-4 bg-white/90 backdrop-blur-sm rounded-3xl px-4 py-3 border border-gray-200 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] font-semibold text-green-600"><?= esc($isVideo ? 'Video' : 'Foto') ?></p>
                                    <h3 class="text-base font-semibold text-blue-900 leading-snug"><?= esc($caption) ?></h3>
                                </div>
                                <span class="text-xs font-semibold text-slate-500"><?= esc($item['created_at'] ?? '') ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="#galeri" class="inline-flex items-center justify-center px-6 py-3 bg-blue-900 text-white font-semibold rounded-full hover:bg-blue-800 transition-colors">
                    Lihat Semua Galeri
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 z-[100] hidden bg-black/90 backdrop-blur-sm items-center justify-center p-4 transition-opacity duration-300 opacity-0">
    <button onclick="closeLightbox()" class="absolute top-6 right-6 lg:top-10 lg:right-10 text-white hover:text-green-400 transition-colors bg-white/10 rounded-full p-2 z-50">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <div class="relative w-full max-w-5xl max-h-[85vh] flex flex-col items-center justify-center">
        <img id="lightbox-img" src="" class="hidden max-h-[80vh] w-auto object-contain rounded-2xl shadow-2xl">
        <iframe id="lightbox-video" class="hidden w-full aspect-video rounded-2xl shadow-2xl" src="" title="Video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        <video id="lightbox-video-file" class="hidden max-h-[80vh] w-full rounded-2xl shadow-2xl" controls playsinline></video>
        <p id="lightbox-caption" class="text-white text-lg font-medium mt-4 text-center tracking-wide"></p>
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
                const embedUrl = url.includes('embed/') ? url : url.replace(/watch\?v=([A-Za-z0-9_-]{11})/, 'embed/$1').replace('youtu.be/', 'www.youtube.com/embed/');
                lightboxVideo.src = embedUrl + (embedUrl.includes('?') ? '&' : '?') + 'autoplay=1';
                lightboxVideo.classList.remove('hidden');
            } else {
                lightboxVideoFile.src = url;
                lightboxVideoFile.classList.remove('hidden');
            }
        }
    }

    function closeLightbox() {
        lightbox.classList.add('opacity-0');
        setTimeout(() => {
            lightbox.classList.add('hidden');
            lightboxImg.src = '';
            lightboxVideo.src = '';
            lightboxVideoFile.src = '';
        }, 300);
    }

    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });
</script>
