<?php

namespace Database\Factories;

use App\Models\Carrera;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlumnoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni' => $this->faker->unique()->randomNumber(8, true),
            'nombre' => $this->faker->firstName(),
            'apellido' => $this->faker->lastName(),
            'direccion' => $this->faker->address(),
            'carrera_id' => Carrera::all()->random()->id, // Toma una carrera al azar de las que ya existen
        ];
    }
}