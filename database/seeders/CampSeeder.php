<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camp;

class CampSeeder extends Seeder
{
    public function run(): void
    {
        Camp::updateOrCreate(
            ['name' => 'IX Camp 2026'],
            [
                'location'   => 'Tingo María - Honolulo',
                'start_date' => '2026-02-16',
                'end_date'   => '2026-02-20',
            ]
        );
    }
}
