<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camper;

class CamperoSeeder extends Seeder
{
    public function run(): void
    {
        // 500 campers: 250 M / 250 F
        Camper::factory()->count(250)->create(['sex' => 'M']);
        Camper::factory()->count(250)->create(['sex' => 'F']);
    }
}
