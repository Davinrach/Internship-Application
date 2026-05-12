<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApprovalToAttendancesTable extends Migration
{
    public function up()
    {
        $fields = [
            'is_approved' => [
                'type'       => 'BOOLEAN',
                'default'    => false,
                'null'       => false,
            ],
            'approved_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
                'null'       => true,
            ],
            'approved_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];
        $this->forge->addColumn('attendances', $fields);
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE');
    }

    public function down()
    {
        $this->forge->dropColumn('attendances', ['is_approved', 'approved_by', 'approved_at']);
    }
}
