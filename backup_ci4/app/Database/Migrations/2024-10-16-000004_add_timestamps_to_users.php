<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToUsers extends Migration
{
    public function up()
    {
        // Add created_at if missing
        try {
            $this->forge->addColumn('users', [
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'role',
                ],
            ]);
        } catch (\Throwable $e) {
            // Ignore if column already exists
        }

        // Add updated_at if missing
        try {
            $this->forge->addColumn('users', [
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'created_at',
                ],
            ]);
        } catch (\Throwable $e) {
            // Ignore if column already exists
        }
    }

    public function down()
    {
        // Drop columns if present
        try {
            $this->forge->dropColumn('users', 'updated_at');
        } catch (\Throwable $e) {
        }

        try {
            $this->forge->dropColumn('users', 'created_at');
        } catch (\Throwable $e) {
        }
    }
}