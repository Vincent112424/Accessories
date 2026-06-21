<?php
// Script to update staff1@gmail.com to active status
require 'app/Config/Database.php';

// Get database connection
$config = new Config\Database();
$db = $config->connect();

// Update the staff account
$builder = $db->table('users');
$builder->set('is_active', 1);
$builder->where('email', 'staff1@gmail.com');
$result = $builder->update();

echo "Update result: " . ($result ? "Success" : "Failed") . "\n";
echo "Affected rows: " . $db->affectedRows() . "\n";