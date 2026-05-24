<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pedido;
use App\Models\Libro;
use App\Models\Alumno;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        // Tomamos 10 libros al azar
        $libros = Libro::inRandomOrder()->take(10)->get();

        foreach ($libros as $libro) {
            Pedido::create([
                'alumno_id' => Alumno::all()->random()->id,
                'libro_id' => $libro->id,
                'fecha' => now()->subDays(rand(1, 30)), // Una fecha al azar el último mes
            ]);
        }
    }
}