<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePriceHistoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
            ],
            'old_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'new_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'changed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('price_history');
    }

    public function down()
    {
        $this->forge->dropTable('price_history');
    }
}
