<?php
// Restore the deleted staff1 account into the users table

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/codeigniter4/framework/system/Common.php';

use App\Models\UserModel;

$userModel = new UserModel();

$email = 'staff1@gmail.com';
$plainPassword = 'staffpass1';

$existing = $userModel->where('email', $email)->first();

$data = [
    'fullname'   => 'Staff 1',
    'email'      => $email,
    'password'   => password_hash($plainPassword, PASSWORD_DEFAULT),
    'role'       => 'staff',
    'is_active'  => 1,
];

if ($existing) {
    $userModel->update($existing['id'], $data);
    echo "Updated existing account for {$email} (ID: {$existing['id']}). Active set to 1.\n";
} else {
    $userModel->insert($data);
    $id = $userModel->getInsertID();
    echo "Restored account for {$email} (ID: {$id}). Active set to 1.\n";
}

echo "Done.\n";