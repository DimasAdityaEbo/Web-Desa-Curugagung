<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Profil Desa</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola informasi sejarah, visi, dan misi desa.</p>
        </div>
    </div>

    <!-- Flash messages handled globally by SweetAlert -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="<?= base_url('admin/profil/update') ?>" method="POST" class="p-6 md:p-8">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 gap-8">
                
                <!-- Input Sejarah -->
                <div>
                    <label for="sejarah" class="block text-sm font-semibold text-gray-700 mb-2">Sejarah Desa</label>
                    <textarea id="sejarah" name="sejarah" rows="6" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" 
                        placeholder="Tuliskan sejarah desa di sini..."><?= esc($profil['sejarah']) ?></textarea>
                    <p class="text-xs text-gray-500 mt-2">Ceritakan asal mula dan sejarah singkat terbentuknya desa.</p>
                </div>

                <!-- Input Visi & Misi (Grid 2 Kolom di Desktop) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="visi" class="block text-sm font-semibold text-gray-700 mb-2">Visi</label>
                        <textarea id="visi" name="visi" rows="5" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" 
                            placeholder="Contoh: Terwujudnya Desa yang Mandiri dan Sejahtera"><?= esc($profil['visi']) ?></textarea>
                    </div>
                    <div>
                        <label for="misi" class="block text-sm font-semibold text-gray-700 mb-2">Misi</label>
                        <textarea id="misi" name="misi" rows="5" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" 
                            placeholder="1. Meningkatkan kualitas pendidikan...&#10;2. Membangun infrastruktur..."><?= esc($profil['misi']) ?></textarea>
                    </div>
                </div>

                <!-- Input Tujuan & Letak Geografis -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="tujuan" class="block text-sm font-semibold text-gray-700 mb-2">Tujuan</label>
                        <textarea id="tujuan" name="tujuan" rows="4" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" 
                            placeholder="Tujuan pemerintahan desa..."><?= esc($profil['tujuan']) ?></textarea>
                    </div>
                    <div>
                        <label for="letak_geografis" class="block text-sm font-semibold text-gray-700 mb-2">Letak Geografis</label>
                        <textarea id="letak_geografis" name="letak_geografis" rows="4" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" 
                            placeholder="Batas Utara: ...&#10;Batas Selatan: ..."><?= esc($profil['letak_geografis']) ?></textarea>
                    </div>
                </div>

            </div>

            <!-- Tombol Simpan -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors duration-200 flex items-center shadow-md">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
            
        </form>
    </div>

<?= $this->endSection() ?>