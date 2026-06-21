<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class RestoreStaffSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $email = 'staff1@gmail.com';
        $plainPassword = 'staffpass1';

        $data = [
            'fullname'  => 'Staff 1',
            'email'     => $email,
            'password'  => password_hash($plainPassword, PASSWORD_DEFAULT),
            'role'      => 'staff',
            'is_active' => 1,
        ];

        $existing = $userModel->where('email', $email)->first();

        if ($existing) {
            $userModel->update($existing['id'], $data);
            echo "Updated existing account for {$email} (ID: {$existing['id']}). Active set to 1." . PHP_EOL;
        } else {
            $userModel->insert($data);
            $id = $userModel->getInsertID();
            echo "Restored account for {$email} (ID: {$id}). Active set to 1." . PHP_EOL;
        }
    }
}