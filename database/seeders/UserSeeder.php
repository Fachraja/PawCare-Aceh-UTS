<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun demo untuk tiap role.
     * Password admin diambil dari ADMIN_PASSWORD (wajib diisi di production).
     * Owner dan adopter memakai password demo "password".
     */
    public function run(): void
    {
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $accounts = [
            ['name' => 'Admin PawCare',   'email' => 'admin@pawcare.test',   'role' => User::ROLE_ADMIN,   'password' => $adminPassword],
            ['name' => 'Owner PawCare',   'email' => 'owner@pawcare.test',   'role' => User::ROLE_OWNER,   'password' => 'password'],
            ['name' => 'Adopter PawCare', 'email' => 'adopter@pawcare.test', 'role' => User::ROLE_ADOPTER, 'password' => 'password'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make($account['password']),
                ]
            );
        }
    }
}
