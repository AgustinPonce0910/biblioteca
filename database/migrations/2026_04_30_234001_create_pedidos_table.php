<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            
            // Relación con Alumnos
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            
            // Relación con Libros (asumiendo que tu tabla se llama 'libros')
            $table->foreignId('libro_id')->unique()->constrained('libros')->onDelete('cascade');            
            $table->date('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};