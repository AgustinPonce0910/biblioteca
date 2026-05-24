<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    // Esto permite que Laravel guarde datos en estos campos
    protected $fillable = ['nombre', 'descripcion'];

    // Relación: Una carrera tiene muchos alumnos (lo usaremos luego)
    public function alumnos()
    {
        return $this->hasMany(Alumno::class);
    }
}