<?php

namespace Database\Seeders;

use App\Models\TicketCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TicketCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pengajuan Akun / Reset Email', 'code' => 'pengajuan-akun-reset-email', 'icon' => 'fa fa-envelope', 'color' => '#3c8dbc'],
            ['name' => 'E-Office', 'code' => 'e-office', 'icon' => 'fa fa-briefcase', 'color' => '#f39c12'],
            ['name' => 'E-Absen', 'code' => 'e-absen', 'icon' => 'fa fa-clock-o', 'color' => '#00a65a'],
            ['name' => 'Domain Dan Hosting', 'code' => 'domain-hosting', 'icon' => 'fa fa-server', 'color' => '#f56954'],
            ['name' => 'Jaringan', 'code' => 'jaringan', 'icon' => 'fa fa-wifi', 'color' => '#605ca8'],
        ];

        foreach ($categories as $category) {
            TicketCategory::updateOrCreate(
                ['code' => $category['code']],
                ['id' => (string) Str::uuid(), 'active' => true] + $category
            );
        }
    }
}
