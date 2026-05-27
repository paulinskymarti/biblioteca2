<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;
    
    protected $fillable = ['dni', 'nombre', 'apellido', 'direccion', 'carrera_id', 'nombre_archivo','base64','mime'];
public function carrera() {
    return $this->belongsTo(Carrera::class);
}
public function pedidos() {
    return $this->hasMany(Pedido::class);
}}
