<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            LevelSeeder::class,
            AccessGroupSeeder::class,
            MenuSeeder::class,
            UserSeeder::class,
            AccessMenuSeeder::class,
        ]);
        $this->command->info('Seeder successfully.');
        $this->command->line('');
        $this->command->info('=== Akun Login yang Tersedia ===');
        $this->command->line('');
        $this->command->info('1. ADMIN');
        $this->command->line('   Email: admin@helpdesk.com');
        $this->command->line('   Password: admin123');
        $this->command->line('');
        $this->command->info('2. TEKNISI');
        $this->command->line('   Email: teknisi@helpdesk.com');
        $this->command->line('   Password: teknisi123');
        $this->command->line('');
        $this->command->info('3. USER');
        $this->command->line('   Email: user@helpdesk.com');
        $this->command->line('   Password: user123');
        $this->command->line('');
    }
}
