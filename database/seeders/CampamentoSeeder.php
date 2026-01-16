<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Iglesia;

class IglesiaSeeder extends Seeder
{
    public function run(): void
    {
        $iglesias = [
            'IBB Hebrón - Tingo María',
            'Primera Iglesia Bautista De Huancayo',
            'Iglesia Bautista "A Manera de la Biblia" Jauja',
            'Iglesia Bautista "Berea"-Lima',
            'IB.Gracia sobre Gracia del Callao ',
            'IBB  Pucallpa',
            'IBB Chayana',
            'IBB Tarapoto',
        ];

        foreach ($iglesias as $nombre) {
            Iglesia::updateOrCreate(['nombre' => $nombre], ['nombre' => $nombre]);
        }
    }
}
