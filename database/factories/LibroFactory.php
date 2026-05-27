<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Libro>
 */
class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(3),
            'isbn' => fake()->boolean(80) ? fake()->unique()->isbn13() : null,
            'anio_publicacion' => fake()->numberBetween(1950, (int) date('Y')),
            'resumen' => fake()->paragraphs(fake()->numberBetween(1, 2), true),
            'categoria_id' => Categoria::factory(),
        ];
    }
}
