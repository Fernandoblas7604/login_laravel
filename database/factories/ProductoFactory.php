<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria; 
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre'       => fake()->unique()->words(3, true),

            'descripcion'  => fake()->paragraph(2),

            'precio'       => fake()->randomFloat(2, 10, 5000),

            'stock'        => fake()->numberBetween(0, 200),

            'categoria_id' => Categoria::factory(),
        ];
    }
}
