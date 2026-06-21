<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGcashFieldsToOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'gcash_reference' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'payment',
            ],
            'gcash_receipt' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'gcash_reference',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['gcash_reference', 'gcash_receipt']);
    }
}
