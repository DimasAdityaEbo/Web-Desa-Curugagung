<!-- Section Profil Desa -->
<section id="profil" class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- ========================================== -->
        <!-- 1. SAMBUTAN KEPALA DESA -->
        <!-- ========================================== -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100 mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                <!-- Foto Kades -->
                <div class="lg:col-span-5 bg-slate-900 relative min-h-[380px] overflow-hidden group">
                    <?php
                        $kadesFoto = $kades['foto'] ?? ($settings['foto_kades'] ?? '');
                        $kadesPlaceholder = 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=1974&auto=format&fit=crop';
                        if ($kadesFoto === '') {
                            $kadesPhoto = $kadesPlaceholder;
                        } elseif (preg_match('#^https?://#i', $kadesFoto)) {
                            $kadesPhoto = $kadesFoto;
                        } else {
                            $kadesPhoto = base_url('uploads/aparatur/' . ltrim($kadesFoto, '/'));
                        }
                    ?>
                    <img src="<?= esc($kadesPhoto) ?>" alt="Foto Kepala Desa" class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent lg:hidden"></div>
                    <div class="absolute bottom-6 left-6 right-6 lg:hidden text-white">
                        <span class="text-xs uppercase tracking-widest font-semibold text-teal-400">Kepala Desa</span>
                        <h3 class="text-2xl font-bold"><?= esc($kades['nama'] ?? $settings['nama_kades'] ?? 'Nama Kepala Desa') ?></h3>
                    </div>
                </div>

                <!-- Konten Sambutan -->
                <div class="lg:col-span-7 p-8 md:p-12 lg:p-14 flex flex-col justify-center">
                    <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-teal-50 text-teal-700 border border-teal-200/60 font-semibold text-xs uppercase tracking-wider mb-6 w-max">
                        <i class="fas fa-quote-left mr-2 text-teal-500"></i> Sambutan Kepala Desa
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-blue-900 mb-1 hidden lg:block"><?= esc($kades['nama'] ?? $settings['nama_kades'] ?? 'Nama Kepala Desa') ?></h2>
                    <p class="text-base font-semibold text-teal-600 mb-6 hidden lg:block"><?= esc($kades['jabatan'] ?? $settings['jabatan_kades'] ?? 'Kepala Desa') ?></p>
                    
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-base space-y-4">
                        <?= isset($kades['sambutan']) && !empty($kades['sambutan']) ? $kades['sambutan'] : ($profil['sambutan'] ?? '<p>Selamat datang di website resmi Pemerintah Desa. Kami berkomitmen untuk memberikan pelayanan publik yang transparan, akuntabel, dan inovatif bagi seluruh lapisan masyarakat.</p>') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 2. TENTANG DESA -->
        <!-- ========================================== -->
        <div class="mb-20">
            <div class="text-center mb-16">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                    <i class="fas fa-landmark mr-2"></i> Identitas & Visi
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Tentang Desa Kami</h2>
                <p class="text-slate-500 mt-3 max-w-xl mx-auto">Mengenal lebih dekat sejarah, visi misi, dan letak geografis wilayah desa kami.</p>
                <div class="w-20 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Kolom Kiri: Sejarah & Geografis -->
                <div class="space-y-8">
                    <!-- Sejarah -->
                    <div class="bg-white p-8 rounded-3xl shadow-md border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center text-xl mb-6 shadow-md">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-4">Sejarah Desa</h3>
                        <p class="text-slate-600 leading-relaxed text-justify">
                            <?= esc($profil['sejarah'] ?? 'Sejarah desa belum tersedia.') ?>
                        </p>
                    </div>
                    
                    <!-- Letak Geografis -->
                    <div class="bg-white p-8 rounded-3xl shadow-md border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center text-xl mb-6 shadow-md">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-4">Letak Geografis</h3>
                        <ul class="space-y-3 text-slate-600 leading-relaxed">
                            <?php if (!empty($profil['letak_geografis'])): ?>
                                <?php foreach (explode("\n", $profil['letak_geografis']) as $item): ?>
                                    <?php $trimmedItem = trim($item); ?>
                                    <?php if ($trimmedItem !== ''): ?>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-teal-500 mt-1 mr-3 flex-shrink-0"></i>
                                            <span><?= esc($trimmedItem) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="flex items-start">
                                    <i class="fas fa-info-circle text-slate-400 mt-1 mr-3"></i>
                                    <span>Letak geografis belum tersedia.</span>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- Kolom Kanan: Visi, Misi, Tujuan -->
                <div class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 rounded-3xl shadow-xl p-8 md:p-12 text-white flex flex-col justify-between border border-slate-800 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-8 -mr-8 w-48 h-48 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Visi -->
                    <div class="mb-8">
                        <span class="inline-block text-xs uppercase tracking-widest text-teal-400 font-bold mb-2">Arah Pembangunan</span>
                        <h3 class="text-2xl font-bold text-white mb-3">Visi</h3>
                        <p class="text-slate-200 text-lg font-medium leading-relaxed bg-white/5 p-5 rounded-2xl border border-white/10">
                            <?= esc($profil['visi'] ?? 'Visi belum tersedia.') ?>
                        </p>
                    </div>
                    
                    <!-- Misi -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-teal-300 mb-3">Misi</h3>
                        <ul class="space-y-2.5 text-slate-300">
                            <?php if (!empty($profil['misi'])): ?>
                                <?php foreach (explode("\n", $profil['misi']) as $m): ?>
                                    <?php if (trim($m) !== ''): ?>
                                        <li class="flex items-start">
                                            <i class="fas fa-arrow-right text-teal-400 mt-1.5 mr-3 flex-shrink-0 text-xs"></i>
                                            <span><?= esc($m) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="text-slate-400">Misi belum tersedia.</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Tujuan -->
                    <div>
                        <h3 class="text-2xl font-bold text-emerald-300 mb-3">Tujuan Utama</h3>
                        <ul class="space-y-2 text-slate-300">
                            <?php if (!empty($profil['tujuan'])): ?>
                                <?php foreach (explode("\n", $profil['tujuan']) as $t): ?>
                                    <?php if (trim($t) !== ''): ?>
                                        <li class="flex items-start">
                                            <i class="fas fa-check text-emerald-400 mt-1.5 mr-3 flex-shrink-0 text-xs"></i>
                                            <span><?= esc($t) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="text-slate-400">Tujuan belum tersedia.</li>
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
            <div class="text-center mb-12">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                    <i class="fas fa-chart-pie mr-2"></i> Demografi & Wilayah
                </span>
                <h2 class="text-3xl font-extrabold text-blue-900">Statistik Desa</h2>
                <p class="text-slate-500 mt-2">Data administratif dan kependudukan wilayah desa kami</p>
                <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Grid Kartu Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
                <?php if (!empty($statistik) && is_array($statistik)): ?>
                    <?php
                        $gradients = [
                            'from-teal-400 to-teal-600',
                            'from-blue-400 to-blue-600',
                            'from-emerald-400 to-emerald-600',
                            'from-indigo-400 to-indigo-600',
                            'from-purple-400 to-purple-600',
                            'from-amber-400 to-amber-600'
                        ];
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
                            $grad = $gradients[$index % count($gradients)];
                            $iconClass = !empty($item['icon']) ? trim($item['icon']) : null;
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
                            } elseif (!preg_match('/^(fas|far|fab|fa-solid|fa-regular|fa-brands|fa)\s+/', $iconClass)) {
                                $iconClass = 'fas ' . $iconClass;
                            }
                        ?>
                        <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br <?= $grad ?> text-white flex items-center justify-center mb-4 text-xl shadow-md">
                                <i class="<?= esc($iconClass) ?>"></i>
                            </div>
                            <h4 class="text-2xl sm:text-3xl font-extrabold text-blue-900 mb-1"><?= esc($item['nilai']) ?></h4>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider"><?= esc($item['nama_statistik']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full bg-white p-8 rounded-2xl text-center text-slate-400 border border-slate-100">
                        Statistik belum tersedia.
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>