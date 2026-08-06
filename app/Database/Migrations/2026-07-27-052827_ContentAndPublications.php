<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ContentAndPublications extends Migration
{
    public function up()
    {
        // 1. Tabel Kategori
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kategori'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'tipe'           => ['type' => 'ENUM', 'constraint' => ['berita', 'dokumen', 'galeri'], 'default' => 'berita'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kategori', true);

        // 2. Tabel Berita
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'judul'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'konten'      => ['type' => 'LONGTEXT'],
            'thumbnail'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['draft', 'publish'], 'default' => 'draft'],
            'views'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('berita', true);

        // 3. Tabel Agenda
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kegiatan'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'deskripsi'      => ['type' => 'TEXT', 'null' => true],
            'lokasi'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'tgl_mulai'      => ['type' => 'DATETIME'],
            'tgl_selesai'    => ['type' => 'DATETIME'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('agenda', true);

        // 4. Tabel Pengumuman
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'judul'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'isi'         => ['type' => 'TEXT'],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengumuman', true);
    }

    public function down()
    {
        $this->forge->dropTable('pengumuman', true);
        $this->forge->dropTable('agenda', true);
        $this->forge->dropTable('berita', true);
        $this->forge->dropTable('kategori', true);
    }
}