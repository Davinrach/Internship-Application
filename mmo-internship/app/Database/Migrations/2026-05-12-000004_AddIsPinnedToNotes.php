<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsPinnedToNotes extends Migration
{
    public function up()
    {
        $this->forge->addColumn('notes', [
            'is_pinned' => [
                'type'       => 'BOOLEAN',
                'default'    => false,
                'after'      => 'content'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('notes', 'is_pinned');
    }
}
