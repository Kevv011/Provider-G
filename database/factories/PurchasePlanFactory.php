<?php

namespace Database\Factories;

use App\Enums\PurchasePlanStatus;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PurchasePlan>
 */
class PurchasePlanFactory extends Factory
{
    /**
     * Estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizational_unit_id' => OrganizationalUnit::factory(),
            'fiscal_year' => now()->addYear()->year,
            'status' => PurchasePlanStatus::Draft,
            'submitted_at' => null,
            'created_by' => User::factory(),
        ];
    }

    /**
     * Plan enviado.
     */
    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PurchasePlanStatus::Submitted,
            'submitted_at' => now(),
        ]);
    }

    /**
     * Plan entregado.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PurchasePlanStatus::Delivered,
            'submitted_at' => now()->subDay(),
            'delivered_at' => now(),
        ]);
    }
}
