<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarreraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->jobTitle(), // Genera un nombre de profesión/carrera
            'descripcion' => $this->faker->sentence(10), // Una oración de 10 palabras
        ];
    }
}