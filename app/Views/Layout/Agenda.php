<?php
$agendaItems = $agenda ?? [];
$today = date('Y-m-d');
$monthName = date('F Y');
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

<section id="agenda" class="bg-white py-20 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Agenda & Kegiatan Desa</h2>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Pantau jadwal program kerja, musyawarah, dan acara penting kemasyarakatan di desa kami.</p>
            <div class="w-24 h-1 bg-green-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <div class="w-full lg:w-7/12 xl:w-2/3 bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl md:text-2xl font-bold text-blue-900"><?= esc(ucfirst(strftime('%B %Y', strtotime($year . '-' . $month . '-01')))) ?></h3>
                    <div class="flex space-x-2">
                        <button class="px-4 py-2 rounded-lg bg-blue-50 text-blue-800 font-semibold text-sm hover:bg-blue-100 transition-colors">Hari Ini</button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-2 mb-4">
                    <div class="text-center font-bold text-sm text-gray-500 uppercase tracking-wider">Sen</div>
                    <div class="text-center font-bold text-sm text-gray-500 uppercase tracking-wider">Sel</div>
                    <div class="text-center font-bold text-sm text-gray-500 uppercase tracking-wider">Rab</div>
                    <div class="text-center font-bold text-sm text-gray-500 uppercase tracking-wider">Kam</div>
                    <div class="text-center font-bold text-sm text-gray-500 uppercase tracking-wider">Jum</div>
                    <div class="text-center font-bold text-sm text-red-500 uppercase tracking-wider">Sab</div>
                    <div class="text-center font-bold text-sm text-red-500 uppercase tracking-wider">Min</div>
                </div>

                <div class="grid grid-cols-7 gap-2 md:gap-3 text-sm md:text-base">
                    <?php for ($i = 0; $i < $firstDay; $i++): ?>
                        <div class="aspect-square flex items-center justify-center text-gray-300 rounded-xl"></div>
                    <?php endfor; ?>

                    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                        <?php $dateValue = sprintf('%04d-%02d-%02d', $year, (int) $month, $day); ?>
                        <?php $hasEvent = isset($eventDays[$dateValue]); ?>
                        <?php $isToday = $dateValue === $today; ?>
                        <div class="aspect-square flex flex-col items-center justify-center rounded-xl transition-colors relative <?= $isToday ? 'bg-blue-800 text-white shadow-md' : ($hasEvent ? 'bg-blue-50 text-blue-900 border border-blue-200' : 'text-gray-700 hover:bg-blue-50') ?>">
                            <span class="font-medium"><?= esc($day) ?></span>
                            <?php if ($hasEvent): ?>
                                <div class="absolute bottom-2 w-2 h-2 bg-green-500 rounded-full"></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="mt-8 flex flex-wrap gap-4 text-xs font-medium text-gray-500 justify-center border-t border-gray-100 pt-6">
                    <div class="flex items-center"><span class="w-3 h-3 bg-blue-800 rounded-full mr-2"></span> Hari Ini</div>
                    <div class="flex items-center"><span class="w-3 h-3 bg-blue-600 rounded-full mr-2"></span> Agenda</div>
                </div>
            </div>

            <div class="w-full lg:w-5/12 xl:w-1/3 flex flex-col">
                <div class="bg-gray-50 rounded-2xl p-6 md:p-8 h-full border border-gray-100">
                    <h3 class="text-xl font-bold text-blue-900 mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Kegiatan Terdekat
                    </h3>

                    <?php if (empty($agendaItems)): ?>
                        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 text-center text-sm text-gray-600">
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
                                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-blue-800 hover:shadow-md transition-shadow">
                                    <p class="text-xs font-bold text-blue-800 mb-1"><?= esc($dateLabel) ?></p>
                                    <h4 class="font-bold text-gray-800 text-sm md:text-base mb-2"><?= esc($item['nama_kegiatan'] ?? 'Agenda Desa') ?></h4>
                                    <div class="flex items-start text-xs text-gray-500 space-x-4">
                                        <div class="flex items-center"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?= esc($item['jam'] ?? 'Jam belum ditentukan') ?></div>
                                        <div class="flex items-center"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg> <?= esc($location) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6 text-center">
                        <a href="<?= esc(base_url('agenda')) ?>" class="inline-block text-sm font-semibold text-blue-800 hover:text-green-600 transition-colors">
                            Lihat Semua Agenda &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
