<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => (string) env('SPK_ADMIN_EMAIL', 'admin@spkkos.test')],
            [
                'name' => (string) env('SPK_ADMIN_NAME', 'Administrator'),
                'role' => UserRole::Admin,
                'password' => Hash::make((string) env('SPK_ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ]
        );
    }
}
