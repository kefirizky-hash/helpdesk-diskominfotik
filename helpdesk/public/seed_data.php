<?php

/**
 * Seed Users - Jalankan file ini di browser: http://localhost/helpdesk/seed_data.php
 * HAPUS FILE INI SETELAH SELESAI!
 */

// Load Laravel
require_once __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo '<h2>🔄 Seeding Users...</h2>';

    // 1. Insert Levels
    echo '<p>📝 Inserting levels...</p>';
    DB::table('levels')->updateOrInsert(
        ['code' => 'admin'],
        [
            'name' => 'Administrator',
            'code' => 'admin',
            'access' => json_encode(['read' => true, 'create' => true, 'delete' => true, 'update' => true]),
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    DB::table('levels')->updateOrInsert(
        ['code' => 'teknisi'],
        [
            'name' => 'Teknisi',
            'code' => 'teknisi',
            'access' => json_encode(['read' => true, 'create' => true, 'delete' => true, 'update' => true]),
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    DB::table('levels')->updateOrInsert(
        ['code' => 'user'],
        [
            'name' => 'User',
            'code' => 'user',
            'access' => json_encode(['read' => true, 'create' => true, 'delete' => false, 'update' => false]),
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    echo '<p>✓ Levels created</p>';

    // 2. Get level IDs
    $adminLevel = DB::table('levels')->where('code', 'admin')->first();
    $teknisiLevel = DB::table('levels')->where('code', 'teknisi')->first();
    $userLevel = DB::table('levels')->where('code', 'user')->first();

    $adminLevelId = $adminLevel->id ?? 2;
    $teknisiLevelId = $teknisiLevel->id ?? 4;
    $userLevelId = $userLevel->id ?? 3;

    // 3. Delete existing users
    echo '<p>🗑️ Deleting existing users...</p>';
    DB::table('users')->whereIn('email', ['admin@helpdesk.com', 'teknisi@helpdesk.com', 'user@helpdesk.com'])->delete();

    // 4. Insert Users using Model to trigger password hashing
    echo '<p>👤 Inserting users...</p>';

    $userData = [
        [
            'first_name' => 'Admin',
            'last_name' => 'Sistem',
            'email' => 'admin@helpdesk.com',
            'password' => 'admin123', // Will be auto-hashed by setPasswordAttribute
            'level_id' => $adminLevelId,
            'access_group_id' => 1,
        ],
        [
            'first_name' => 'Teknisi',
            'last_name' => 'Support',
            'email' => 'teknisi@helpdesk.com',
            'password' => 'admin123',
            'level_id' => $teknisiLevelId,
            'access_group_id' => 1,
        ],
        [
            'first_name' => 'User',
            'last_name' => 'Biasa',
            'email' => 'user@helpdesk.com',
            'password' => 'admin123',
            'level_id' => $userLevelId,
            'access_group_id' => 1,
        ],
    ];

    foreach ($userData as $user) {
        \App\Models\User::create($user);
        echo "<p>✓ Created: {$user['email']}</p>";
    }

    echo '<hr>';
    echo '<h2>✅ Seeding Completed!</h2>';
    echo '<h3>Login Credentials:</h3>';
    echo "<table border='1' cellpadding='10'>";
    echo '<tr><th>Role</th><th>Email</th><th>Password</th></tr>';
    echo '<tr><td>Admin</td><td>admin@helpdesk.com</td><td>admin123</td></tr>';
    echo '<tr><td>Teknisi</td><td>teknisi@helpdesk.com</td><td>admin123</td></tr>';
    echo '<tr><td>User</td><td>user@helpdesk.com</td><td>admin123</td></tr>';
    echo '</table>';

    echo '<hr>';
    echo '<p><strong>⚠️ IMPORTANT: Delete this file after use!</strong></p>';
    echo '<p><code>seed_data.php</code></p>';

} catch (\Exception $e) {
    echo "<h2 style='color:red'>❌ Error: ".$e->getMessage().'</h2>';
    echo '<pre>'.$e->getTraceAsString().'</pre>';
}
