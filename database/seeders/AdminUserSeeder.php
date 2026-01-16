<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rannoverng@gmail.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('pasw0rd2026$'),
                // Si tienes columna role o is_admin, descomenta:
                // 'role' => 'admin',
                // 'is_admin' => true,
            ]
        );
    }
}

