<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ChurchSeeder::class,
            CampSeeder::class,
            EquipoSeeder::class,
            CamperSeeder::class,
        ]);
    }
}
