<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MediaAndArchives extends Migration
{
    public function up()
    {
        // 1. Tabel Galeri
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'judul'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'   => ['type' => 'VARCHAR', 'constraint' => 255], // path gambar atau link youtube
            'tipe'        => ['type' => 'ENUM', 'constraint' => ['foto', 'video'], 'default' => 'foto'],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('galeri', true);

        // 2. Tabel Dokumen Publik
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'judul'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'kategori_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Relasi ke tabel kategori (Perdes, APBDes, dll)
            'file_path'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'total_download' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('dokumen_publik', true);
    }

    public function down()
    {
        $this->forge->dropTable('dokumen_publik', true);
        $this->forge->dropTable('galeri', true);
    }
}