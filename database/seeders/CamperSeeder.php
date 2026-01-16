<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camper;

class CamperSeeder extends Seeder
{
    public function run(): void
    {
        Camper::factory()->count(250)->create(['sex' => 'M']);
        Camper::factory()->count(250)->create(['sex' => 'F']);
    }
}
