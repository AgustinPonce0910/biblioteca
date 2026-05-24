<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'nombre',
        'apellido',
        'carrera_id',
        'foto', // <-- Aquí va el Base64
    ];

    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }
}