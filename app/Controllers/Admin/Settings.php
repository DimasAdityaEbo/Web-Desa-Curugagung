<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $rawSettings = $this->settingModel->findAll();
        $settings = [];
        foreach ($rawSettings as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $data = [
            'title'    => 'Pengaturan Website & Desa',
            'settings' => $settings
        ];

        return view('admin/settings/index', $data);
    }

    public function update()
    {
        $postData = $this->request->getPost();

        foreach ($postData as $key => $value) {
            if ($key === 'banner_desa') {
                continue;
            }

            $exists = $this->settingModel->where('key_name', $key)->first();

            if ($exists) {
                $this->settingModel->update($exists['id'], [
                    'value'      => $value,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                $this->settingModel->insert([
                    'key_name'   => $key,
                    'value'      => $value,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        $bannerFile = $this->request->getFile('banner_desa');
        if ($bannerFile && $bannerFile->isValid() && !$bannerFile->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/banner';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $bannerFile->getRandomName();
            $bannerFile->move($uploadPath, $newName);

            $bannerPath = 'uploads/banner/' . $newName;
            $exists = $this->settingModel->where('key_name', 'banner_desa')->first();

            if ($exists) {
                $this->settingModel->update($exists['id'], [
                    'value'      => $bannerPath,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                $this->settingModel->insert([
                    'key_name'   => 'banner_desa',
                    'value'      => $bannerPath,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        return redirect()->to('/admin/settings')->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}