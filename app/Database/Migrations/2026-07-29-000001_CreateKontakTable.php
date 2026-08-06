<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKontakTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'alamat'      => ['type' => 'TEXT', 'null' => true],
            'maps'        => ['type' => 'TEXT', 'null' => true],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'whatsapp'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'facebook'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'instagram'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'youtube'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kontak', true);
    }

    public function down()
    {
        $this->forge->dropTable('kontak', true);
    }
}
