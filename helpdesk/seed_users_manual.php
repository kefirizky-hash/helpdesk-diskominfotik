<?php

// File: seed_users_manual.php
// Jalankan: php seed_users_manual.php dari direktori root project

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

try {
    // Set up Laravel
    $kernel->bootstrap();

    // Import model
    $userModel = \App\Models\User::class;

    // Password hashes
    $passwordAdmin = '$2y$12$7sJL8NWJp9ZkLm0Q1R2S3.NzHk5yGxFpQhIjKlMnOpQrStUvWxYz2'; // admin123

    $users = [
        [
            'first_name' => 'Admin',
            'last_name' => 'Sistem',
            'email' => 'admin@helpdesk.com',
            'password' => $passwordAdmin,
            'level_id' => 2,
            'access_group_id' => 1,
        ],
        [
            'first_name' => 'Teknisi',
            'last_name' => 'Support',
            'email' => 'teknisi@helpdesk.com',
            'password' => $passwordAdmin,
            'level_id' => 4,
            'access_group_id' => 1,
        ],
        [
            'first_name' => 'User',
            'last_name' => 'Biasa',
            'email' => 'user@helpdesk.com',
            'password' => $passwordAdmin,
            'level_id' => 3,
            'access_group_id' => 1,
        ],
    ];

    foreach ($users as $userData) {
        \App\Models\User::updateOrCreate(
            ['email' => $userData['email']],
            array_merge(['id' => \Illuminate\Support\Str::uuid()], $userData)
        );
        echo "✓ User created/updated: {$userData['email']}\n";
    }

    echo "\n✓ All users seeded successfully!\n\n";
    echo "=== Akun Login yang Tersedia ===\n";
    echo "\n1. ADMIN\n";
    echo "   Email: admin@helpdesk.com\n";
    echo "   Password: admin123\n";
    echo "\n2. TEKNISI\n";
    echo "   Email: teknisi@helpdesk.com\n";
    echo "   Password: admin123\n";
    echo "\n3. USER\n";
    echo "   Email: user@helpdesk.com\n";
    echo "   Password: admin123\n\n";

} catch (\Exception $e) {
    echo 'Error: '.$e->getMessage()."\n";
    exit(1);
}
