<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed a reusable admin account for the Breeze dashboard.
     */
    public function run(): void
    {
        // Allow custom credentials from .env while keeping predictable local defaults.
        $name = env('ADMIN_NAME', 'Razief Raftransyah');
        $email = env('ADMIN_EMAIL', 'admin@razief.test');
        $password = env('ADMIN_PASSWORD', 'password');

        // updateOrCreate keeps the seeder idempotent when it is executed multiple times.
        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ],
        );
    }
}
