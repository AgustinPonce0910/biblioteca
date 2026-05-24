<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    use HasFactory;

    // Con esta línea le decís a Laravel: "No busques 'imagens', la tabla es 'imagenes'"
    protected $table = 'imagenes';

    protected $fillable = ['nombre_archivo', 'base64_data', 'tipo'];
}