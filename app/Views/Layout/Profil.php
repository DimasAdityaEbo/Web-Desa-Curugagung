<!-- Section Profil Desa -->
<!-- Load Font Awesome for statistik icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
<section id="profil" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- ========================================== -->
        <!-- 1. SAMBUTAN KEPALA DESA -->
        <!-- ========================================== -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-blue-800 mb-20">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
                <!-- Foto Kades -->
                <div class="md:col-span-4 bg-gray-200 relative min-h-[300px]">
                    <!-- Ganti src dengan foto Kepala Desa jika tersedia -->
                    <?php $kadesPhoto = $kades['foto'] ?? ($settings['foto_kades'] ?? 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=1974&auto=format&fit=crop'); ?>
                    <img src="<?= esc($kadesPhoto) ?>" alt="Foto Kepala Desa" class="absolute inset-0 w-full h-full object-cover object-top">
                </div>
                <!-- Konten Sambutan -->
                <div class="md:col-span-8 p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                    <div class="inline-block px-4 py-1 rounded-full bg-green-100 text-green-700 font-semibold text-sm mb-4 w-max">
                        Sambutan Kepala Desa
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-blue-900 mb-2"><?= esc($kades['nama'] ?? $settings['nama_kades'] ?? 'Nama Kepala Desa') ?></h2>
                    <p class="text-lg font-medium text-gray-500 mb-6"><?= esc($kades['jabatan'] ?? $settings['jabatan_kades'] ?? 'Kepala Desa') ?></p>
                    
                    <div class="prose max-w-none text-gray-600 leading-relaxed space-y-4">
                        <?= isset($kades['sambutan']) && !empty($kades['sambutan']) ? $kades['sambutan'] : ($profil['sambutan'] ?? '<p>Selamat datang di website resmi Pemerintah Desa. Kami berkomitmen untuk memberikan informasi dan pelayanan terbaik.</p>') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 2. TENTANG DESA -->
        <!-- ========================================== -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-900">Tentang Desa Kami</h2>
                <div class="w-24 h-1 bg-green-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Kolom Kiri: Sejarah & Geografis -->
                <div class="space-y-8">
                    <!-- Sejarah -->
                    <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-blue-800">
                        <h3 class="text-xl font-bold text-blue-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Sejarah Desa
                        </h3>
                        <p class="text-gray-600 leading-relaxed text-justify">
                            <?= esc($profil['sejarah'] ?? 'Sejarah desa belum tersedia.') ?>
                        </p>
                    </div>
                    
                    <!-- Letak Geografis -->
                    <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-green-600">
                        <h3 class="text-xl font-bold text-blue-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Letak Geografis
                        </h3>
                        <ul class="list-disc list-outside ml-5 space-y-2 text-gray-600 leading-relaxed">
                            <?php if (!empty($profil['letak_geografis'])): ?>
                                <?php foreach (explode("\n", $profil['letak_geografis']) as $item): ?>
                                    <?php $trimmedItem = trim($item); ?>
                                    <?php if ($trimmedItem !== ''): ?>
                                        <li><?= esc($trimmedItem) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>Letak geografis belum tersedia.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- Kolom Kanan: Visi, Misi, Tujuan -->
                <div class="bg-blue-900 rounded-xl shadow-xl p-8 md:p-10 text-white">
                    <!-- Visi -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-green-400 mb-3 border-b border-blue-700 pb-2">Visi</h3>
                        <p class="text-lg font-medium leading-relaxed">
                            <?= esc($profil['visi'] ?? 'Visi belum tersedia.') ?>
                        </p>
                    </div>
                    
                    <!-- Misi -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-green-400 mb-3 border-b border-blue-700 pb-2">Misi</h3>
                        <ul class="list-disc list-outside ml-5 space-y-2 text-gray-200">
                            <?php if (!empty($profil['misi'])): ?>
                                <?php foreach (explode("\n", $profil['misi']) as $m): ?>
                                    <li><?= esc($m) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>Misi belum tersedia.</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Tujuan -->
                    <div>
                        <h3 class="text-2xl font-bold text-green-400 mb-3 border-b border-blue-700 pb-2">Tujuan</h3>
                        <ul class="list-disc list-outside ml-5 space-y-2 text-gray-200">
                            <?php if (!empty($profil['tujuan'])): ?>
                                <?php foreach (explode("\n", $profil['tujuan']) as $t): ?>
                                    <li><?= esc($t) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>Tujuan belum tersedia.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 3. STATISTIK DESA -->
        <!-- ========================================== -->
        <div>
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-blue-900">Statistik Desa</h2>
                <p class="text-gray-600 mt-3">Data demografi dan administratif Desa Sukamaju Mandiri</p>
            </div>

            <!-- Grid Kartu Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
                <?php if (!empty($statistik) && is_array($statistik)): ?>
                    <?php
                        $colorClasses = ['blue','green','indigo','purple','yellow','red'];
                        $defaultMap = [
                            'penduduk' => 'fas fa-users',
                            'kepala keluarga' => 'fas fa-home',
                            'kk' => 'fas fa-user-friends',
                            'dusun' => 'fas fa-tree',
                            'rw' => 'fas fa-layer-group',
                            'rt' => 'fas fa-users',
                            'hektar' => 'fas fa-ruler-combined',
                            'luas' => 'fas fa-mountain',
                            'berita' => 'fas fa-newspaper',
                        ];
                    ?>
                    <?php foreach ($statistik as $index => $item): ?>
                        <?php
                            $idx = $index % count($colorClasses);
                            $clr = $colorClasses[$idx];
                            $borderClass = 'border-b-4 border-' . $clr . '-600';

                            // Resolve icon: prefer explicit DB value, else map by name
                            $iconClass = !empty($item['icon']) ? $item['icon'] : null;
                            if (empty($iconClass)) {
                                $nameLower = strtolower($item['nama_statistik']);
                                foreach ($defaultMap as $k => $v) {
                                    if (strpos($nameLower, $k) !== false) {
                                        $iconClass = $v;
                                        break;
                                    }
                                }
                            }
                            if (empty($iconClass)) {
                                $iconClass = 'fas fa-chart-bar';
                            }

                            // Circle background color based on index
                            $bgClass = 'bg-' . $clr . '-50 text-' . $clr . '-600';
                        ?>
                        <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 <?= $borderClass ?> text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 <?= $bgClass ?> rounded-full flex items-center justify-center mb-3 text-xl">
                                <i class="<?= esc($iconClass) ?>"></i>
                            </div>
                            <h4 class="text-3xl font-bold text-blue-900 mb-1"><?= esc($item['nilai']) ?></h4>
                            <span class="text-sm font-medium text-gray-500 uppercase tracking-wide"><?= esc($item['nama_statistik']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500">Statistik belum tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>