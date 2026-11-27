<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Super Admin default
        User::updateOrCreate(
            ['email' => 'admin@undangan.local'],
            [
                'name' => 'Super Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('Admin#2026!'),
                'role' => UserRole::Admin,
                'must_change_password' => false,
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Pelanggan default (simulasi password awal yang wajib diganti)
        User::updateOrCreate(
            ['email' => 'pelanggan@undangan.local'],
            [
                'name' => 'Pelanggan Uji Coba',
                'phone' => '081987654321',
                'password' => Hash::make('PasswordAwal123!'),
                'role' => UserRole::Customer,
                'must_change_password' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
