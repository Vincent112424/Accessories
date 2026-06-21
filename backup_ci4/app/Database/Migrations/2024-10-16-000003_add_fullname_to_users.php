<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFullnameToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'fullname' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'after' => 'id',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'fullname');
    }
}