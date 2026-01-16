<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Camper;
use App\Models\Church;

class CamperFactory extends Factory
{
    protected $model = Camper::class;

    public function definition(): array
    {
        $sex = $this->faker->randomElement(['M', 'F']);

        // Ojo: birth_date en date, y debe calzar con edad aprox. (12-35)
        $age = $this->faker->numberBetween(12, 35);
        $birthDate = now()->subYears($age)->subDays($this->faker->numberBetween(0, 365))->toDateString();

        return [
            'church_id'       => Church::inRandomOrder()->value('id') ?? 1,
            'dni'             => $this->faker->unique()->numerify('########'),
            'first_name'      => $this->faker->firstName($sex === 'M' ? 'male' : 'female'),
            'last_name'       => $this->faker->lastName() . ' ' . $this->faker->lastName(),
            'birth_date'      => $birthDate,
            'sex'             => $sex,
            'believer'        => $this->faker->boolean(75) ? 1 : 0,
            'education_level' => $this->faker->randomElement(['PRIMARIA','SECUNDARIA','TECNICO','UNIVERSITARIO','POSGRADO','OTRO']),
            'phone'           => $this->faker->optional()->numerify('9########'),
            'notes'           => $this->faker->optional()->sentence(),
        ];
    }
}
