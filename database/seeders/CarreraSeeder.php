<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrera;

class CarreraSeeder extends Seeder
{
    public function run(): void
    {
        // Esto creará 10 carreras de prueba automáticamente
        Carrera::factory(10)->create();
    }
}