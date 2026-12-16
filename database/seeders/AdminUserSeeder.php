<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial admin account from environment variables.
     */
    public function run(): void
    {
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
            );
        }

        $email = Str::lower(trim((string) $email));

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );
    }
}
