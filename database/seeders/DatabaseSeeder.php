<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            AutorSeeder::class,
            LibroSeeder::class,
            AutorLibroSeeder::class,
            CarreraSeeder::class,

            ]); 

        \App\Models\Alumno::factory(10)->create();

    // 3. Creamos 15 Pedidos aleatorios
    \App\Models\Pedido::factory(15)->create();
    }
}
