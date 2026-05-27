<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Seeder;

class AutorLibroSeeder extends Seeder
{
    public function run(): void
    {
        $autoresIds = Autor::query()->pluck('id');

        if ($autoresIds->isEmpty()) {
            return;
        }

        Libro::query()->each(function (Libro $libro) use ($autoresIds): void {
            $cantidad = random_int(1, min(3, $autoresIds->count()));

            $idsSeleccionados = $autoresIds
                ->shuffle()
                ->take($cantidad)
                ->values()
                ->all();

            $libro->autores()->syncWithoutDetaching($idsSeleccionados);
        });
    }
}
