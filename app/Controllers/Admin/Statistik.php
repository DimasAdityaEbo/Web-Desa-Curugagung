<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StatistikModel;

class Statistik extends BaseController
{
    protected $statistikModel;

    public function __construct()
    {
        $this->statistikModel = new StatistikModel();
    }

    public function index()
    {
        // Jika data statistik masih kosong, kita buatkan data default pancingan
        $statistik = $this->statistikModel->findAll();
        if (empty($statistik)) {
            $defaults = [
                ['nama_statistik' => 'Total Penduduk', 'nilai' => 2450, 'icon' => 'fas fa-users'],
                ['nama_statistik' => 'Kepala Keluarga (KK)', 'nilai' => 780, 'icon' => 'fas fa-home'],
                ['nama_statistik' => 'Jumlah Dusun', 'nilai' => 4, 'icon' => 'fas fa-map-signs'],
                ['nama_statistik' => 'Jumlah RW', 'nilai' => 12, 'icon' => 'fas fa-layer-group'],
                ['nama_statistik' => 'Jumlah RT', 'nilai' => 36, 'icon' => 'fas fa-th-large'],
                ['nama_statistik' => 'Luas Wilayah (Ha)', 'nilai' => 320, 'icon' => 'fas fa-chart-area'],
            ];
            foreach ($defaults as $row) {
                $this->statistikModel->insert($row);
            }
            $statistik = $this->statistikModel->findAll();
        }

        $data = [
            'title'     => 'Manajemen Statistik Desa',
            'statistik' => $statistik
        ];

        return view('admin/statistik/index', $data);
    }

    public function update()
    {
        $ids     = $this->request->getPost('id');
        $nilais  = $this->request->getPost('nilai');
        $namas   = $this->request->getPost('nama_statistik');
        $icons   = $this->request->getPost('icon');

        foreach ($ids as $index => $id) {
            $this->statistikModel->update($id, [
                'nama_statistik' => $namas[$index],
                'nilai'          => $nilais[$index],
                'icon'           => $icons[$index],
            ]);
        }

        return redirect()->to('/admin/statistik')->with('success', 'Data statistik desa berhasil diperbarui.');
    }
}