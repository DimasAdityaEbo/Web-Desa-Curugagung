<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MasterDesa extends Migration
{
    public function up()
    {
        // 1. Tabel Profil Desa
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 1, 'unsigned' => true, 'auto_increment' => true],
            'sejarah'          => ['type' => 'TEXT', 'null' => true],
            'visi'             => ['type' => 'TEXT', 'null' => true],
            'misi'             => ['type' => 'TEXT', 'null' => true],
            'tujuan'           => ['type' => 'TEXT', 'null' => true],
            'letak_geografis'  => ['type' => 'TEXT', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('profil_desa', true);

        // 2. Tabel Aparatur Desa
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'jabatan'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'foto'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sambutan'       => ['type' => 'TEXT', 'null' => true], // Khusus untuk Kepala Desa
            'is_kades'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'urutan'         => ['type' => 'INT', 'constraint' => 3, 'default' => 99],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('aparatur_desa', true);

        // 3. Tabel Statistik Desa
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_statistik' => ['type' => 'VARCHAR', 'constraint' => 100],
            'nilai'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'icon'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true], // class icon misal: fa-users
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('statistik_desa', true);
    }

    public function down()
    {
        $this->forge->dropTable('statistik_desa', true);
        $this->forge->dropTable('aparatur_desa', true);
        $this->forge->dropTable('profil_desa', true);
    }
}