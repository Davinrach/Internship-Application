<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLampiranToLogbooks extends Migration
{
    public function up()
    {
        $this->forge->addColumn('logbooks', [
            'lampiran' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'catatan_kendala'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('logbooks', 'lampiran');
    }
}
