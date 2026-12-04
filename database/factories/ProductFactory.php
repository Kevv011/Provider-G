<?php

namespace Database\Factories;

use App\Enums\UnitOfMeasure;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => mb_strtoupper(rtrim(fake()->unique()->sentence(3, false), '.')),
            'unit_of_measure' => fake()->randomElement(UnitOfMeasure::cases()),
            'reference_price' => fake()->randomFloat(2, 1, 150),
            'is_active' => true,
        ];
    }

    /**
     * Producto inactivo.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
