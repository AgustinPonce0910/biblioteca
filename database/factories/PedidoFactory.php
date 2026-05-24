<?php

namespace Database\Factories;

use App\Models\Alumno;
use App\Models\Libro;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    public function definition(): array
    {
        // Obtenemos los IDs de libros que YA están pedidos
        $librosOcupados = Pedido::pluck('libro_id')->toArray();

        // Buscamos un libro que NO esté en esa lista
        $libroDisponible = Libro::whereNotIn('id', $librosOcupados)->inRandomOrder()->first();

        // Si por alguna razón no hay libros disponibles, esto va a fallar, 
        // pero para el seed de prueba va a andar bien.
        return [
            'alumno_id' => Alumno::all()->random()->id,
            'libro_id' => $libroDisponible ? $libroDisponible->id : Libro::all()->random()->id,
            'fecha' => $this->faker->date(),
        ];
    }
}