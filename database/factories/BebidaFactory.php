<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bebida>
 */
class BebidaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'capacidad' => fake()->numberBetween(100, 200),
            'stock' => fake()->numberBetween(100, 200),
            'tipo' => fake()->word(),
            'marca' => fake()->word()
        ];
    }
}
