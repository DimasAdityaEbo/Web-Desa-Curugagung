<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Models\UmkmModel;

class Umkm extends BaseController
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
        $umkmModel = new UmkmModel();
        $umkm = $umkmModel->orderBy('id', 'DESC')->findAll();

        return view('Web/umkm_list', [
            'settings' => $this->getSettings(),
            'umkm' => $umkm,
        ]);
    }
}
