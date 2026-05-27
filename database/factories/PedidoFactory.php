<?php

namespace Database\Factories;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'alumno_id' => \App\Models\Alumno::all()->random()->id,
            'libro_id' => \App\Models\Libro::all()->random()->id,
            'fecha' => $this->faker->date(),
        ];
    }
}
