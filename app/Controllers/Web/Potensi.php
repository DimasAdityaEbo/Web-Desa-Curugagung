<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\PotensiModel;

class Potensi extends BaseController
{
    public function index()
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $potensiModel = new PotensiModel();
        $potensi = $potensiModel->orderBy('id', 'DESC')->findAll();

        return view('Web/potensi_index', [
            'settings' => $settings,
            'potensi' => $potensi,
        ]);
    }

    public function detail($id = null)
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $potensiModel = new PotensiModel();
        $potensi = $potensiModel->find($id);
        if (! $potensi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Potensi tidak ditemukan.');
        }

        return view('Web/potensi_detail', [
            'settings' => $settings,
            'potensi' => $potensi,
        ]);
    }
}
