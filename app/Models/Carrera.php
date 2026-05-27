<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion'];

    // Relación: Una Carrera -> tiene muchos Alumnos (HasMany)
    public function alumnos() {
        return $this->hasMany(Alumno::class);
    }
}
