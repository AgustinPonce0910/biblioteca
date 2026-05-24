<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagenes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_archivo')->nullable(); // Para Libros (Storage)
            $table->longText('base64_data')->nullable();   // Para Alumnos (Base64)
            $table->string('tipo');                        // 'libro' o 'alumno'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes');
    }
};