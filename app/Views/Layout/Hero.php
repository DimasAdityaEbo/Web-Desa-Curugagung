<!-- Tambahkan script ini di tag <head> jika belum menggunakan instalasi npm Tailwind -->
<!-- <script src="https://cdn.tailwindcss.com"></script> -->

<!-- Hero Section -->
<section class="relative overflow-hidden h-screen">
    <!-- Banner Latar Belakang dengan Overlay -->
    <div class="absolute inset-0 z-0">
        <?php $heroImage = !empty($settings['banner_desa']) ? base_url($settings['banner_desa']) : 'https://images.unsplash.com/photo-1596487600858-69df5d688863?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'; ?>
        <img src="<?= esc($heroImage) ?>" alt="Banner Desa" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black opacity-40"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 h-full flex flex-col items-center justify-center text-center text-white">
        
        <h1 class="font-bold text-4xl md:text-5xl lg:text-6xl xl:text-7xl tracking-tight leading-tight mb-4 drop-shadow-md">
            <?= esc($settings['nama_desa'] ?? 'Desa') ?>
        </h1>
        
        <p class="text-xl md:text-2xl font-medium max-w-3xl mb-12 drop-shadow-sm">
            <?= esc($settings['motto_desa'] ?? '') ?>
        </p>
        
        <a href="#potensi" class="inline-block bg-blue-800 text-white hover:bg-blue-900 font-semibold py-4 px-10 rounded-full shadow-lg transform hover:scale-105 transition-all duration-300 ease-in-out text-lg focus:outline-none focus:ring-4 focus:ring-blue-300">
            Jelajahi Potensi Desa
            <svg class="w-5 h-5 ml-2 inline-block -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>

    </div>
</section>