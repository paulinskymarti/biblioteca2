<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Carrera;

class CarreraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Carrera::create([
        'nombre' => 'Análisis de Sistemas',
        'descripcion' => 'Carrera enfocada en el diseño y desarrollo de software.'
    ]);

    \App\Models\Carrera::create([
        'nombre' => 'Programación',
        'descripcion' => 'Tecnicatura superior en desarrollo de aplicaciones.'
    ]);
    }
}
