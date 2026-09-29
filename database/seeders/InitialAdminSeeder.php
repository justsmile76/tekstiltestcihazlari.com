<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (! is_string($password) || strlen($password) < 12) {
            throw new \RuntimeException('INITIAL_ADMIN_PASSWORD en az 12 karakter olmalıdır.');
        }

        Admin::updateOrCreate(
            ['email' => 'admin@tekstiltestcihazlari.com'],
            [
                'name' => 'Site Yöneticisi',
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'is_active' => true,
            ],
        );
    }
}
