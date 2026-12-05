<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti email di bawah dengan email Google Anda
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name'      => 'Administrator',
                'role'      => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info("Admin seeded: {$adminEmail}");
    }
}
