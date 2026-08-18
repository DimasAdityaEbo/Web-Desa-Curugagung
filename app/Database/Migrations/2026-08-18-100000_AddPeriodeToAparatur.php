<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPeriodeToAparatur extends Migration
{
    public function up()
    {
        $this->forge->addColumn('aparatur_desa', [
            'periode' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => 'Periode Saat Ini',
                'after'      => 'jabatan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('aparatur_desa', 'periode');
    }
}
