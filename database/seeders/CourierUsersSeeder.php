<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CourierUsersSeeder extends Seeder
{
    public function run(): void
    {
        $couriers = [
            ['email' => 'lbc@gmail.com', 'name' => 'LBC', 'password' => 'lbc123'],
            ['email' => 'jnt@gmail.com', 'name' => 'JNT', 'password' => 'jnt123'],
        ];

        foreach ($couriers as $courier) {
            $data = [
                'email' => $courier['email'],
                'password' => Hash::make($courier['password']),
            ];

            if (Schema::hasColumn('users', 'name')) {
                $data['name'] = $courier['name'];
            }
            if (Schema::hasColumn('users', 'fullname')) {
                $data['fullname'] = $courier['name'];
            }
            if (Schema::hasColumn('users', 'role')) {
                $data['role'] = 'deliverer';
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $data['is_active'] = 1;
            }
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $data['email_verified_at'] = now();
            }
            if (Schema::hasColumn('users', 'created_at')) {
                $data['created_at'] = now();
            }
            if (Schema::hasColumn('users', 'updated_at')) {
                $data['updated_at'] = now();
            }

            DB::table('users')->updateOrInsert(['email' => $courier['email']], $data);
        }
    }
}
