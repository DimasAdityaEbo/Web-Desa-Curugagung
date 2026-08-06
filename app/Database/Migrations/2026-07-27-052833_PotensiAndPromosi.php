<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PotensiAndPromosi extends Migration
{
    public function up()
    {
        // 1. Tabel Potensi Desa
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori'       => ['type' => 'VARCHAR', 'constraint' => 100], // Pertanian, Perikanan, dll
            'deskripsi'      => ['type' => 'TEXT', 'null' => true],
            'foto'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('potensi_desa', true);

        // 2. Tabel UMKM
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_usaha'  => ['type' => 'VARCHAR', 'constraint' => 200],
            'pemilik'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'produk'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'foto'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'lokasi'      => ['type' => 'TEXT'],
            'kontak'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('umkm', true);

        // 3. Tabel Wisata
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_wisata' => ['type' => 'VARCHAR', 'constraint' => 200],
            'deskripsi'   => ['type' => 'TEXT'],
            'foto'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'jam_buka'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga_tiket' => ['type' => 'VARCHAR', 'constraint' => 100],
            'link_gmaps'  => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('wisata', true);
    }

    public function down()
    {
        $this->forge->dropTable('wisata', true);
        $this->forge->dropTable('umkm', true);
        $this->forge->dropTable('potensi_desa', true);
    }
}