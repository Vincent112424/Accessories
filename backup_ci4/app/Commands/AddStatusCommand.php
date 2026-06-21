<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class AddStatusCommand extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:add_status_column';
    protected $description = 'Adds the is_active column to the users table.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users');

        if (!in_array('is_active', $fields)) {
            $db->query('ALTER TABLE `users` ADD `is_active` TINYINT(1) NOT NULL DEFAULT 1');
            CLI::write('`is_active` column added successfully.', 'green');
        } else {
            CLI::write('`is_active` column already exists.', 'yellow');
        }
    }
}