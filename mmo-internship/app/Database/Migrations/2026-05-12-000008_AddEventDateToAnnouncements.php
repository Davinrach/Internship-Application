<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEventDateToAnnouncements extends Migration
{
    public function up()
    {
        $this->forge->addColumn('announcements', [
            'event_date' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'content'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('announcements', 'event_date');
    }
}
