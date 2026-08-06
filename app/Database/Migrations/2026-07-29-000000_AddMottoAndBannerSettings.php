<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMottoAndBannerSettings extends Migration
{
    public function up()
    {
        $settings = [
            [
                'key_name'   => 'motto_desa',
                'value'      => '',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key_name'   => 'banner_desa',
                'value'      => '',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($settings as $setting) {
            $exists = $this->db->table('settings')
                ->where('key_name', $setting['key_name'])
                ->get()
                ->getRowArray();

            if (!$exists) {
                $this->db->table('settings')->insert($setting);
            }
        }
    }

    public function down()
    {
        $this->db->table('settings')
            ->whereIn('key_name', ['motto_desa', 'banner_desa'])
            ->delete();
    }
}
