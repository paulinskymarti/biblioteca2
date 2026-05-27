<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    
    protected $fillable = ['alumno_id', 'libro_id', 'fecha'];
    public function alumno() {
    return $this->belongsTo(Alumno::class);
}
public function libro() {
    return $this->belongsTo(Libro::class);
}
}
