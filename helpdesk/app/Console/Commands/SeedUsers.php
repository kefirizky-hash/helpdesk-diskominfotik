<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SeedUsers extends Command
{
    protected $signature = 'seed:users';

    protected $description = 'Seed users dengan 3 level (admin, teknisi, user)';

    public function handle()
    {
        $users = [
            [
                'first_name' => 'Admin',
                'last_name' => 'Sistem',
                'email' => 'admin@helpdesk.com',
                'password' => Hash::make('admin123'),
                'level_id' => 2,
                'access_group_id' => 1,
            ],
            [
                'first_name' => 'Teknisi',
                'last_name' => 'Support',
                'email' => 'teknisi@helpdesk.com',
                'password' => Hash::make('teknisi123'),
                'level_id' => 4,
                'access_group_id' => 1,
            ],
            [
                'first_name' => 'User',
                'last_name' => 'Biasa',
                'email' => 'user@helpdesk.com',
                'password' => Hash::make('user123'),
                'level_id' => 3,
                'access_group_id' => 1,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge(['id' => Str::uuid()], $userData)
            );
            $this->info("User created/updated: {$user->email}");
        }

        $this->info('Users seeded successfully!');
        $this->line('');
        $this->info('=== Akun Login yang Tersedia ===');
        $this->line('');
        $this->info('1. ADMIN');
        $this->line('   Email: admin@helpdesk.com');
        $this->line('   Password: admin123');
        $this->line('');
        $this->info('2. TEKNISI');
        $this->line('   Email: teknisi@helpdesk.com');
        $this->line('   Password: teknisi123');
        $this->line('');
        $this->info('3. USER');
        $this->line('   Email: user@helpdesk.com');
        $this->line('   Password: user123');
        $this->line('');
    }
}
