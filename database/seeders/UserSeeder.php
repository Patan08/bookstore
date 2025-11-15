<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $now = Carbon::now();

        // Admin tetap
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => $faker->phoneNumber,
            'address' => $faker->address,
            'email_verified_at' => $now,
        ]);

        // User tetap (misal untuk testing/login manual)
        User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'phone' => $faker->phoneNumber,
            'address' => $faker->address,
            'email_verified_at' => $now,
        ]);

        // 9 user acak
        for ($i = 1; $i <= 9; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('user123'),
                'role' => 'user',
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'email_verified_at' => $now,
            ]);
        }
    }
}
