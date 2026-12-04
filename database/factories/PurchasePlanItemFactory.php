<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PurchasePlanItem>
 */
class PurchasePlanItemFactory extends Factory
{
    /**
     * Estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'purchase_plan_id' => PurchasePlan::factory(),
            'product_id' => Product::factory(),
            'unit_price' => fake()->randomFloat(2, 1, 150),
            'quantity' => fake()->numberBetween(1, 100),
        ];
    }
}
