<!-- Section Struktur Pemerintahan -->
<section id="pemerintahan" class="bg-white py-20 relative">
    <!-- Ornamen Latar Belakang (Opsional untuk kesan elegan) -->
    <div class="absolute top-0 left-0 w-full h-64 bg-blue-50/50 rounded-b-[100px] md:rounded-b-[200px] z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Judul Section -->
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-blue-900">Struktur Pemerintahan Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Susunan aparatur Pemerintah Desa yang siap melayani masyarakat dengan sepenuh hati.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <?php
            $aparatur = $aparatur ?? [];
            $periodeList = $periode_list ?? [];
            $selectedPeriode = $periode ?? null;

            if (!empty($periodeList) && ($selectedPeriode === null || !in_array($selectedPeriode, $periodeList, true))) {
                $selectedPeriode = $periodeList[0];
            }

            if (!empty($selectedPeriode)) {
                $aparatur = array_values(array_filter($aparatur, function ($item) use ($selectedPeriode) {
                    return (string) ($item['periode'] ?? '') === (string) $selectedPeriode;
                }));
            }
        ?>

        <?php if (!empty($periodeList)): ?>
            <div class="flex justify-center mb-8">
                <div class="w-full max-w-md">
                    <label for="periode-aparatur" class="block text-sm font-semibold text-gray-700 mb-2 text-center">Pilih Periode</label>
                    <select id="periode-aparatur" onchange="window.location.href = '<?= current_url() ?>?periode=' + encodeURIComponent(this.value)" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-700">
                        <?php foreach ($periodeList as $periodeItem): ?>
                            <option value="<?= esc($periodeItem) ?>" <?= $selectedPeriode === $periodeItem ? 'selected' : '' ?>><?= esc($periodeItem) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($aparatur)): ?>
            <!-- Fallback: tampilkan konten statis jika database kosong -->
            <div class="text-center text-gray-500 py-12">Data aparatur belum tersedia.</div>
        <?php else: ?>

            <?php
                // Temukan Kepala Desa (is_kades == 1)
                $kepala = null;
                foreach ($aparatur as $a) {
                    if (!empty($a['is_kades']) && (int)$a['is_kades'] === 1) {
                        $kepala = $a;
                        break;
                    }
                }

                // Temukan Sekretaris (jabatan mengandung 'sekretaris')
                $sekretaris = null;
                foreach ($aparatur as $a) {
                    if (isset($a['jabatan']) && stripos($a['jabatan'], 'sekretaris') !== false) {
                        $sekretaris = $a;
                        break;
                    }
                }

                // Kategori Kaur & Kasi (cari kata kunci 'kaur' atau 'kasi' atau 'kepala seksi')
                $kaur_kasi = array_filter($aparatur, function($a){
                    return isset($a['jabatan']) && (stripos($a['jabatan'], 'kaur') !== false || stripos($a['jabatan'], 'kasi') !== false || stripos($a['jabatan'], 'kepala seksi') !== false);
                });

                // Kepala Dusun / Kepala Wilayah (kata 'dusun' atau 'kepala dusun' atau 'kadus')
                $kadus = array_filter($aparatur, function($a){
                    return isset($a['jabatan']) && (stripos($a['jabatan'], 'dusun') !== false || stripos($a['jabatan'], 'kadus') !== false || stripos($a['jabatan'], 'kepala dusun') !== false);
                });

                // Sisanya
                $others = array_filter($aparatur, function($a) use ($kepala, $sekretaris, $kaur_kasi, $kadus){
                    // exclude those already categorized
                    if ($kepala && isset($a['id']) && isset($kepala['id']) && $a['id'] == $kepala['id']) return false;
                    if ($sekretaris && isset($a['id']) && isset($sekretaris['id']) && $a['id'] == $sekretaris['id']) return false;
                    foreach ($kaur_kasi as $k) { if (isset($a['id']) && isset($k['id']) && $a['id'] == $k['id']) return false; }
                    foreach ($kadus as $k) { if (isset($a['id']) && isset($k['id']) && $a['id'] == $k['id']) return false; }
                    return true;
                });
            ?>

            <!-- TINGKAT 1: Kepala Desa (Jika ada) -->
            <?php if (!empty($kepala)): ?>
                <div class="flex justify-center mb-8">
                    <div class="w-full max-w-xs">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border-t-4 border-blue-800 group">
                            <div class="h-64 overflow-hidden bg-gray-200">
                                <?php $foto = $kepala['foto'] ?? 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=1974&auto=format&fit=crop'; ?>
                                <img src="<?= esc($foto) ?>" alt="<?= esc($kepala['nama'] ?? 'Kepala Desa') ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-blue-900 mb-2"><?= esc($kepala['nama'] ?? 'Kepala Desa') ?></h3>
                                <span class="inline-block bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-bold tracking-wide">
                                    <?= esc($kepala['jabatan'] ?? 'Kepala Desa') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Sekretaris -->
            <?php if (!empty($sekretaris)): ?>
                <div class="flex justify-center mb-12">
                    <div class="w-full max-w-xs">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-t-4 border-green-600 group">
                            <div class="h-64 overflow-hidden bg-gray-200">
                                <?php $foto = $sekretaris['foto'] ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1976&auto=format&fit=crop'; ?>
                                <img src="<?= esc($foto) ?>" alt="<?= esc($sekretaris['nama'] ?? 'Sekretaris Desa') ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5 text-center">
                                <h3 class="text-lg font-bold text-blue-900 mb-2"><?= esc($sekretaris['nama'] ?? 'Sekretaris Desa') ?></h3>
                                <span class="inline-block bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold tracking-wide">
                                    <?= esc($sekretaris['jabatan'] ?? 'Sekretaris Desa') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Judul Kelompok Perangkat Desa -->
            <div class="text-center mb-8">
                <h4 class="text-xl font-semibold text-gray-700 bg-gray-50 inline-block px-6 py-2 rounded-lg border border-gray-200">Kaur & Kepala Seksi</h4>
            </div>

            <!-- Kaur & Kasi Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mb-12">
                <?php if (!empty($kaur_kasi)): ?>
                    <?php foreach ($kaur_kasi as $p): ?>
                        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden group border border-gray-100">
                            <div class="h-56 overflow-hidden bg-gray-200">
                                <?php $foto = $p['foto'] ?? 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=1974&auto=format&fit=crop'; ?>
                                <img src="<?= esc($foto) ?>" alt="<?= esc($p['nama']) ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-4 text-center">
                                <h3 class="text-md font-bold text-blue-900 mb-1"><?= esc($p['nama']) ?></h3>
                                <p class="text-sm font-semibold text-green-600"><?= esc($p['jabatan']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-gray-500">Belum ada perangkat (kaur/kasi) tercatat.</div>
                <?php endif; ?>
            </div>

            <!-- Judul Kelompok Kepala Wilayah/Dusun -->
            <div class="text-center mb-8 mt-12">
                <h4 class="text-xl font-semibold text-gray-700 bg-gray-50 inline-block px-6 py-2 rounded-lg border border-gray-200">Kepala Kewilayahan (Kepala Dusun)</h4>
            </div>

            <!-- Kepala Dusun Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                <?php if (!empty($kadus)): ?>
                    <?php foreach ($kadus as $d): ?>
                        <div class="bg-white rounded-lg shadow hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col items-center p-4 border border-gray-100">
                            <?php $foto = $d['foto'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1974&auto=format&fit=crop'; ?>
                            <img src="<?= esc($foto) ?>" alt="<?= esc($d['nama']) ?>" class="w-24 h-24 rounded-full object-cover mb-3 border-4 border-gray-50">
                            <h3 class="text-sm font-bold text-blue-900 text-center"><?= esc($d['nama']) ?></h3>
                            <p class="text-xs font-medium text-gray-500 text-center"><?= esc($d['jabatan']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-gray-500">Belum ada kepala dusun tercatat.</div>
                <?php endif; ?>
            </div>

            <!-- Lainnya (fallback untuk anggota lain) -->
            <?php if (!empty($others)): ?>
                <div class="mt-10">
                    <div class="text-center mb-6">
                        <h4 class="text-xl font-semibold text-gray-700">Perangkat Lainnya</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        <?php foreach ($others as $o): ?>
                            <div class="bg-white rounded-xl shadow-md overflow-hidden p-4 text-center">
                                <?php $foto = $o['foto'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=2070&auto=format&fit=crop'; ?>
                                <img src="<?= esc($foto) ?>" alt="<?= esc($o['nama']) ?>" class="w-20 h-20 rounded-full object-cover mb-3 mx-auto border-4 border-gray-50">
                                <h3 class="text-sm font-bold text-blue-900"><?= esc($o['nama']) ?></h3>
                                <p class="text-xs text-gray-500"><?= esc($o['jabatan']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>