<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Church;

class ChurchSeeder extends Seeder
{
    public function run(): void
    {
        $churches = [
            ['name' => 'IBB Hebron - Tingo María', 'city' => 'Tingo María'],
            ['name' => 'Primera Iglesia Bautista de Huancayo', 'city' => 'Huancayo'],
            ['name' => 'Iglesia Bautista "A Manera de la Biblia" Jauja', 'city' => 'Jauja'],
            ['name' => 'Iglesia Bautista "Berea" Lima', 'city' => 'Lima'],
            ['name' => 'IB. Gracia sobre Gracia del Callao', 'city' => 'Callao'],
            ['name' => 'IBB Pucallpa', 'city' => 'Pucallpa'],
            ['name' => 'IBB Chayana', 'city' => null],
            ['name' => 'IBB Tarapoto', 'city' => 'Tarapoto'],
        ];

        foreach ($churches as $c) {
            Church::updateOrCreate(['name' => $c['name']], $c);
        }
    }
}
