<?php
// Manually add the is_active column to the users table if it doesn't exist.
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/codeigniter4/framework/system/Common.php';

$db = \Config\Database::connect();
$fields = $db->getFieldNames('users');

if (!in_array('is_active', $fields)) {
    $db->query('ALTER TABLE `users` ADD `is_active` TINYINT(1) NOT NULL DEFAULT 1');
    echo "`is_active` column added successfully.";
} else {
    echo "`is_active` column already exists.";
}