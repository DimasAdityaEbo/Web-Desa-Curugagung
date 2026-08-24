<!-- Section Struktur Pemerintahan -->
<section id="pemerintahan" class="bg-white py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Judul Section -->
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-sitemap mr-2"></i> Tata Kelola Desa
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Struktur Pemerintahan Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Susunan aparatur Pemerintah Desa yang siap melayani masyarakat dengan penuh integritas.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <?php
            $aparatur = $aparatur ?? [];
            $periodeList = $periode_list ?? [];
            $selectedPeriode = $periode ?? null;

            $defaultAparaturFoto = base_url('assets/images/default-struktur.png');
            $aparaturFotoUrl = static function (?string $filename) use ($defaultAparaturFoto): string {
                if ($filename === null || $filename === '') {
                    return $defaultAparaturFoto;
                }
                if (preg_match('#^https?://#i', $filename)) {
                    return $filename;
                }

                return base_url('uploads/aparatur/' . ltrim($filename, '/'));
            };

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
            <div class="flex justify-center mb-12">
                <div class="inline-flex items-center bg-slate-50 p-2 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase text-slate-500 px-3 flex items-center"><i class="fas fa-calendar-alt mr-2 text-teal-500"></i> Periode:</span>
                    <select id="periode-aparatur" onchange="window.location.href = '<?= current_url() ?>?periode=' + encodeURIComponent(this.value)" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-blue-900 focus:outline-none focus:ring-2 focus:ring-teal-500">
                        <?php foreach ($periodeList as $periodeItem): ?>
                            <option value="<?= esc($periodeItem) ?>" <?= $selectedPeriode === $periodeItem ? 'selected' : '' ?>><?= esc($periodeItem) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($aparatur)): ?>
            <div class="bg-slate-50 rounded-3xl p-12 text-center border border-slate-200">
                <p class="text-slate-500 font-medium">Data aparatur belum tersedia untuk periode ini.</p>
            </div>
        <?php else: ?>

            <?php
                $kepala = null;
                foreach ($aparatur as $a) {
                    if (!empty($a['is_kades']) && (int)$a['is_kades'] === 1) {
                        $kepala = $a;
                        break;
                    }
                }

                $sekretaris = null;
                foreach ($aparatur as $a) {
                    if (isset($a['jabatan']) && stripos($a['jabatan'], 'sekretaris') !== false) {
                        $sekretaris = $a;
                        break;
                    }
                }

                $kaur_kasi = array_filter($aparatur, function($a){
                    return isset($a['jabatan']) && (stripos($a['jabatan'], 'kaur') !== false || stripos($a['jabatan'], 'kasi') !== false || stripos($a['jabatan'], 'kepala seksi') !== false);
                });

                $kadus = array_filter($aparatur, function($a){
                    return isset($a['jabatan']) && (stripos($a['jabatan'], 'dusun') !== false || stripos($a['jabatan'], 'kadus') !== false || stripos($a['jabatan'], 'kepala dusun') !== false);
                });

                $others = array_filter($aparatur, function($a) use ($kepala, $sekretaris, $kaur_kasi, $kadus){
                    if ($kepala && isset($a['id']) && isset($kepala['id']) && $a['id'] == $kepala['id']) return false;
                    if ($sekretaris && isset($a['id']) && isset($sekretaris['id']) && $a['id'] == $sekretaris['id']) return false;
                    foreach ($kaur_kasi as $k) { if (isset($a['id']) && isset($k['id']) && $a['id'] == $k['id']) return false; }
                    foreach ($kadus as $k) { if (isset($a['id']) && isset($k['id']) && $a['id'] == $k['id']) return false; }
                    return true;
                });
            ?>

            <!-- TINGKAT 1: Kepala Desa & Sekretaris -->
            <div class="flex flex-wrap justify-center gap-8 mb-16">
                <?php if (!empty($kepala)): ?>
                    <div class="w-full sm:w-80 bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden group hover:-translate-y-1.5 transition-all duration-300">
                        <div class="h-72 overflow-hidden relative <?= ($foto = $aparaturFotoUrl($kepala['foto'] ?? null)) === $defaultAparaturFoto ? 'bg-slate-100' : 'bg-slate-900' ?>">
                            <img src="<?= esc($foto) ?>" alt="<?= esc($kepala['nama'] ?? 'Kepala Desa') ?>" class="w-full h-full <?= $foto === $defaultAparaturFoto ? 'object-contain p-16' : 'object-cover object-top group-hover:scale-105 transition-transform duration-700' ?>">
                            <div class="absolute top-4 left-4">
                                <span class="bg-gradient-to-r from-teal-500 to-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">Pimpinan Utama</span>
                            </div>
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-extrabold text-blue-900 mb-1"><?= esc($kepala['nama'] ?? 'Kepala Desa') ?></h3>
                            <span class="inline-block bg-teal-50 text-teal-700 font-semibold px-4 py-1 rounded-full text-xs uppercase tracking-wider border border-teal-200">
                                <?= esc($kepala['jabatan'] ?? 'Kepala Desa') ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($sekretaris)): ?>
                    <div class="w-full sm:w-80 bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden group hover:-translate-y-1.5 transition-all duration-300">
                        <div class="h-72 overflow-hidden relative <?= ($foto = $aparaturFotoUrl($sekretaris['foto'] ?? null)) === $defaultAparaturFoto ? 'bg-slate-100' : 'bg-slate-900' ?>">
                            <img src="<?= esc($foto) ?>" alt="<?= esc($sekretaris['nama'] ?? 'Sekretaris Desa') ?>" class="w-full h-full <?= $foto === $defaultAparaturFoto ? 'object-contain p-16' : 'object-cover object-top group-hover:scale-105 transition-transform duration-700' ?>">
                            <div class="absolute top-4 left-4">
                                <span class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">Sekretariat</span>
                            </div>
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-extrabold text-blue-900 mb-1"><?= esc($sekretaris['nama'] ?? 'Sekretaris Desa') ?></h3>
                            <span class="inline-block bg-blue-50 text-blue-700 font-semibold px-4 py-1 rounded-full text-xs uppercase tracking-wider border border-blue-200">
                                <?= esc($sekretaris['jabatan'] ?? 'Sekretaris Desa') ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TINGKAT 2: Kaur & Kasi -->
            <?php if (!empty($kaur_kasi)): ?>
                <div class="mb-16">
                    <div class="text-center mb-8">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Kepala Urusan & Kepala Seksi</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <?php foreach ($kaur_kasi as $p): ?>
                            <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                                <div class="h-60 overflow-hidden bg-slate-100">
                                    <?php $foto = $aparaturFotoUrl($p['foto'] ?? null); ?>
                                    <img src="<?= esc($foto) ?>" alt="<?= esc($p['nama']) ?>" class="w-full h-full <?= $foto === $defaultAparaturFoto ? 'object-contain p-12' : 'object-cover object-top group-hover:scale-105 transition-transform duration-500' ?>">
                                </div>
                                <div class="p-5 text-center">
                                    <h3 class="text-base font-bold text-blue-900 mb-1"><?= esc($p['nama']) ?></h3>
                                    <p class="text-xs font-semibold text-teal-600 uppercase tracking-wider"><?= esc($p['jabatan']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TINGKAT 3: Kepala Dusun -->
            <?php if (!empty($kadus)): ?>
                <div>
                    <div class="text-center mb-8">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Kepala Kewilayahan (Kadus)</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                        <?php foreach ($kadus as $d): ?>
                            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-100 p-5 flex flex-col items-center text-center transition-shadow">
                                <?php $foto = $aparaturFotoUrl($d['foto'] ?? null); ?>
                                <img src="<?= esc($foto) ?>" alt="<?= esc($d['nama']) ?>" class="w-20 h-20 rounded-full mb-3 ring-4 ring-slate-50 shadow-sm <?= $foto === $defaultAparaturFoto ? 'object-contain bg-slate-100 p-2' : 'object-cover' ?>">
                                <h3 class="text-sm font-bold text-blue-900 mb-0.5"><?= esc($d['nama']) ?></h3>
                                <p class="text-xs font-semibold text-slate-500"><?= esc($d['jabatan']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>