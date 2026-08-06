<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitSeeder extends Seeder
{
    public function run()
    {
        // 1. Data Roles (Hak Akses)
        $roles = [
            ['role_name' => 'Administrator'],
            ['role_name' => 'Operator/Perangkat Desa']
        ];
        $this->db->table('roles')->insertBatch($roles);

        // 2. Data Akun Admin Web
        // Password default: admin123
        $users = [
            [
                'nama_lengkap'  => 'Administrator Web',
                'email'         => 'admin@curugagung.desa.id',
                'password'      => password_hash('admin123', PASSWORD_BCRYPT),
                'role_id'       => 1, // ID 1 = Administrator
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('users')->insertBatch($users);

        // 3. Data Pengaturan Awal (Settings)
        $settings = [
            ['key_name' => 'nama_desa', 'value' => 'Curugagung', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'nama_website', 'value' => 'Website Profil Desa Curugagung', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'email_desa', 'value' => 'info@curugagung.desa.id', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'telepon_desa', 'value' => '081234567890', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'alamat_desa', 'value' => 'Kantor Kepala Desa Curugagung', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'motto_desa', 'value' => 'Sejahtera, Aman, Mandiri, dan Berbudaya', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'banner_desa', 'value' => '', 'updated_at' => date('Y-m-d H:i:s')],
            ['key_name' => 'tema_warna', 'value' => 'blue', 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('settings')->insertBatch($settings);

    }
}