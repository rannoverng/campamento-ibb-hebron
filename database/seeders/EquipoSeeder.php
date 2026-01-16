<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camp;
use App\Models\Group;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        $camp = Camp::latest('id')->firstOrFail(); // toma el último camp creado por CampSeeder

        // 8 colores por sexo (total 16 grupos)
        $colors = ['Rojo', 'Azul', 'Verde', 'Amarillo', 'Naranja', 'Morado', 'Blanco', 'Negro'];
        $sexes  = ['M', 'F'];

        foreach ($sexes as $sex) {
            foreach ($colors as $color) {

                // En tu tabla groups el "color" se guarda en name
                $groupName = $color;

                Group::updateOrCreate(
                    [
                        'camp_id' => $camp->id,
                        'sex'     => $sex,
                        'name'    => $groupName,
                    ],
                    [
                        'capacity' => 60, // o null si no quieres capacidad
                    ]
                );
            }
        }
    }
}
