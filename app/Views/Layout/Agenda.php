<?php
$agendaItems = $agenda ?? [];
$today = date('Y-m-d');
$month = date('m');
$year = date('Y');
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);
$firstDay = date('w', mktime(0, 0, 0, (int) $month, 1, (int) $year));
$firstDay = ($firstDay + 6) % 7;
$eventDays = [];
foreach ($agendaItems as $item) {
    if (! empty($item['tgl_mulai'])) {
        $date = date('Y-m-d', strtotime($item['tgl_mulai']));
        $eventDays[$date] = $date;
    }
}
?>

<!-- Section Agenda Desa -->
<section id="agenda" class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-[0.15em] uppercase bg-teal-50 text-teal-700 border border-teal-200 mb-4">
                <i class="fas fa-calendar-alt mr-2"></i> Jadwal Program
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-900">Agenda & Kegiatan Desa</h2>
            <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Jadwal musyawarah, program kerja, dan kegiatan kemasyarakatan di desa kami.</p>
            <div class="w-16 h-1 bg-teal-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Kalender Mini -->
            <div class="w-full lg:w-7/12 xl:w-2/3 bg-white rounded-3xl shadow-xl border border-slate-100 p-6 md:p-8">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold text-blue-900 flex items-center">
                        <i class="fas fa-calendar mr-3 text-teal-500"></i>
                        <?= esc(date('F Y')) ?>
                    </h3>
                    <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-bold rounded-full border border-teal-200 uppercase tracking-wider">Bulan Ini</span>
                </div>

                <div class="grid grid-cols-7 gap-2 mb-3 text-center font-bold text-xs text-slate-400 uppercase tracking-wider">
                    <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div class="text-rose-500">Sab</div><div class="text-rose-500">Min</div>
                </div>

                <div class="grid grid-cols-7 gap-2 text-sm">
                    <?php for ($i = 0; $i < $firstDay; $i++): ?>
                        <div class="aspect-square flex items-center justify-center text-slate-200 rounded-xl"></div>
                    <?php endfor; ?>

                    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                        <?php $dateValue = sprintf('%04d-%02d-%02d', $year, (int) $month, $day); ?>
                        <?php $hasEvent = isset($eventDays[$dateValue]); ?>
                        <?php $isToday = $dateValue === $today; ?>
                        <div class="aspect-square flex flex-col items-center justify-center rounded-xl transition-all relative font-bold text-sm <?= $isToday ? 'bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-md' : ($hasEvent ? 'bg-teal-50 text-teal-900 border border-teal-200' : 'text-slate-700 hover:bg-slate-50') ?>">
                            <span><?= esc($day) ?></span>
                            <?php if ($hasEvent): ?>
                                <div class="w-1.5 h-1.5 bg-teal-500 rounded-full mt-1 shadow-sm"></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="mt-8 flex flex-wrap gap-4 text-xs font-semibold text-slate-400 justify-center border-t border-slate-100 pt-6">
                    <div class="flex items-center"><span class="w-3 h-3 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-full mr-2"></span> Hari Ini</div>
                    <div class="flex items-center"><span class="w-3 h-3 bg-teal-100 border border-teal-300 rounded-full mr-2"></span> Ada Agenda</div>
                </div>
            </div>

            <!-- List Kegiatan -->
            <div class="w-full lg:w-5/12 xl:w-1/3 flex flex-col">
                <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 md:p-8 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-blue-900 mb-6 flex items-center">
                            <i class="fas fa-list-ul text-teal-500 mr-3"></i>
                            Kegiatan Terdekat
                        </h3>

                        <?php if (empty($agendaItems)): ?>
                            <div class="bg-slate-50 p-6 rounded-2xl text-center text-sm text-slate-400 border border-slate-100">
                                Belum ada agenda yang tersedia.
                            </div>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($agendaItems as $item): ?>
                                    <?php
                                        $startDate = ! empty($item['tgl_mulai']) ? date('d F Y', strtotime($item['tgl_mulai'])) : '-';
                                        $endDate = ! empty($item['tgl_selesai']) ? date('d F Y', strtotime($item['tgl_selesai'])) : '';
                                        $dateLabel = $endDate && $endDate !== $startDate ? $startDate . ' - ' . $endDate : $startDate;
                                        $location = $item['lokasi'] ?? 'Lokasi belum ditentukan';
                                    ?>
                                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 hover:border-teal-200 transition-colors group">
                                        <div class="flex items-center gap-2 text-xs font-bold text-teal-600 mb-1">
                                            <i class="far fa-calendar-alt"></i> <?= esc($dateLabel) ?>
                                        </div>
                                        <h4 class="font-extrabold text-blue-900 text-base mb-2 group-hover:text-teal-600 transition-colors"><?= esc($item['nama_kegiatan'] ?? 'Agenda Desa') ?></h4>
                                        <div class="flex items-center text-xs font-medium text-slate-400 gap-4">
                                            <span><i class="far fa-clock mr-1"></i> <?= esc($item['jam'] ?? 'Selesai') ?></span>
                                            <span><i class="fas fa-map-marker-alt mr-1 text-teal-500"></i> <?= esc($location) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-8 pt-4 border-t border-slate-100 text-center">
                        <a href="<?= esc(base_url('agenda')) ?>" class="inline-flex items-center font-bold text-teal-600 hover:text-teal-700 text-sm">
                            Lihat Semua Agenda
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
