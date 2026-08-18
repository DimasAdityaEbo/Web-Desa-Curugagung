<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\WisataModel;

class Wisata extends BaseController
{
    public function index()
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $wisataModel = new WisataModel();
        $wisata = $wisataModel->orderBy('id', 'DESC')->findAll();

        return view('Web/wisata_index', [
            'settings' => $settings,
            'wisata' => $wisata,
        ]);
    }

    public function detail($id = null)
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = [];
        foreach ($settingModel->findAll() as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $wisataModel = new WisataModel();
        $wisata = $wisataModel->find($id);
        if (! $wisata) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Wisata tidak ditemukan.');
        }

        // Ambil wisata lain untuk rekomendasi (maks 3, kecuali yang sedang dilihat)
        $wisataLainnya = $wisataModel->where('id !=', $id)->orderBy('id', 'DESC')->findAll(3);

        return view('Web/wisata_detail', [
            'settings' => $settings,
            'wisata' => $wisata,
            'wisataLainnya' => $wisataLainnya,
        ]);
    }
}
