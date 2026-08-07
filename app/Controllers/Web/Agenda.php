<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\AgendaModel;
use App\Models\SettingModel;

class Agenda extends BaseController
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
        $agendaModel = new AgendaModel();
        $agenda = $agendaModel
            ->orderBy('tgl_mulai', 'ASC')
            ->findAll();

        return view('Web/agenda_list', [
            'settings' => $this->getSettings(),
            'agenda' => $agenda,
        ]);
    }
}
