<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsActiveToUsers extends Migration
{
    public function up()
    {
        // Add `is_active` column to `users` table if it does not exist
        $db = \Config\Database::connect();
        try {
            $fields = $db->getFieldNames('users');
        } catch (\Throwable $e) {
            // If the users table is missing, do nothing to avoid breaking other databases
            return;
        }

        if (!in_array('is_active', $fields)) {
            // Use raw SQL to avoid dependency on Forge when only adding a simple column
            $this->db->query('ALTER TABLE `users` ADD `is_active` TINYINT(1) NOT NULL DEFAULT 1');
        }
    }

    public function down()
    {
        // Safely remove `is_active` column if it exists
        $db = \Config\Database::connect();
        try {
            $fields = $db->getFieldNames('users');
        } catch (\Throwable $e) {
            return;
        }

        if (in_array('is_active', $fields)) {
            $this->db->query('ALTER TABLE `users` DROP COLUMN `is_active`');
        }
    }
}