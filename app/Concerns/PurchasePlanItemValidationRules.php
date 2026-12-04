<?php

namespace App\Concerns;

use App\Models\PurchasePlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait PurchasePlanItemValidationRules
{
    /**
     * Un producto solo aparece una vez por plan (unidad + año fiscal).
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    protected function purchasePlanItemRules(PurchasePlan $purchasePlan, ?int $itemId = null): array
    {
        return [
            'product_id' => [
                'required', 'integer',
                Rule::exists('products', 'id')->where('is_active', true)->whereNull('deleted_at'),
                Rule::unique('purchase_plan_items', 'product_id')
                    ->where('purchase_plan_id', $purchasePlan->id)
                    ->ignore($itemId),
            ],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_id.unique' => 'Este producto ya está en el plan de tu unidad para este año. Edita la línea existente para cambiar la cantidad o el precio.',
            'product_id.exists' => 'El producto seleccionado no está habilitado en el catálogo.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'product_id' => 'producto',
            'unit_price' => 'precio unitario',
            'quantity' => 'cantidad',
        ];
    }
}
