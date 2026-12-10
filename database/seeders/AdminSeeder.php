<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create or update the single administrator account.
     */
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (blank($username) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_USERNAME dan ADMIN_PASSWORD wajib diisi di file .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['username' => $username],
            [
                'name' => config('admin.name', 'Administrator'),
                'email' => config('admin.email') ?: null,
                'password' => Hash::make($password),
            ],
        );
    }
}
