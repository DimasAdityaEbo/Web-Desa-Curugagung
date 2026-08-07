<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\PengumumanModel;
use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pengumuman extends BaseController
{
    protected function getSettings(): array
    {
        $settingModel = new SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        return $settings;
    }

    public function index()
    {
        $pengumumanModel = new PengumumanModel();
        $pengumuman = $pengumumanModel
            ->where('is_active', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('Web/pengumuman_list', [
            'settings' => $this->getSettings(),
            'pengumuman' => $pengumuman,
        ]);
    }

    public function detail($id = null)
    {
        if ($id === null) {
            throw new PageNotFoundException('Pengumuman tidak ditemukan.');
        }

        $pengumumanModel = new PengumumanModel();
        $pengumuman = $pengumumanModel
            ->where('is_active', 1)
            ->find($id);

        if (empty($pengumuman)) {
            throw new PageNotFoundException('Pengumuman tidak ditemukan.');
        }

        return view('Web/pengumuman_detail', [
            'settings' => $this->getSettings(),
            'pengumuman' => $pengumuman,
        ]);
    }
}
