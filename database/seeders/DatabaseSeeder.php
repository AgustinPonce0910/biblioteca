<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            AutorSeeder::class,
            LibroSeeder::class,
            AutorLibroSeeder::class,
            CarreraSeeder::class, 
            AlumnoSeeder::class,
            PedidoSeeder::class, // <-- Agregamos esta al final
            NotaSeeder::class,
        ]);
    }
}