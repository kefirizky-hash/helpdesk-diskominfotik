<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'id' => Str::uuid(),
                'first_name' => 'Admin',
                'last_name' => 'Sistem',
                'email' => 'admin@helpdesk.com',
                'password' => 'admin123',
                'level_id' => 2,
                'access_group_id' => 1,
            ],
            [
                'id' => Str::uuid(),
                'first_name' => 'Teknisi',
                'last_name' => 'Support',
                'email' => 'teknisi@helpdesk.com',
                'password' => 'teknisi123',
                'level_id' => 4,
                'access_group_id' => 1,
            ],
            [
                'id' => Str::uuid(),
                'first_name' => 'User',
                'last_name' => 'Biasa',
                'email' => 'user@helpdesk.com',
                'password' => 'user123',
                'level_id' => 3,
                'access_group_id' => 1,
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
