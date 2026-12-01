<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun demo untuk tiap role. Password semua: "password"
     * (ganti sebelum dipakai di production).
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin PawCare',   'email' => 'admin@pawcare.test',   'role' => User::ROLE_ADMIN],
            ['name' => 'Owner PawCare',   'email' => 'owner@pawcare.test',   'role' => User::ROLE_OWNER],
            ['name' => 'Adopter PawCare', 'email' => 'adopter@pawcare.test', 'role' => User::ROLE_ADOPTER],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
