<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $now = date('Y-m-d H:i:s');

        $users = [
            [
                'fullname'   => 'Admin One',
                'email'      => 'admin1@gmail.com',
                'password'   => password_hash('adminpass1', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'fullname'   => 'Staff One',
                'email'      => 'staff1@gmail.com',
                'password'   => password_hash('staffpass1', PASSWORD_DEFAULT),
                'role'       => 'staff',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $data) {
            $existing = $userModel->where('email', $data['email'])->first();
            if (!$existing) {
                $userModel->insert($data);
            }
        }
    }
}