<?php

namespace App\Http\Requests;

use App\Concerns\PurchasePlanItemValidationRules;
use App\Models\PurchasePlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePurchasePlanItemRequest extends FormRequest
{
    use PurchasePlanItemValidationRules;

    /**
     * Determina si el usuario puede realizar esta solicitud.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->purchasePlan());
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->purchasePlanItemRules($this->purchasePlan());
    }

    /**
     * Plan de compra resuelto desde la ruta.
     */
    private function purchasePlan(): PurchasePlan
    {
        /** @var PurchasePlan */
        return $this->route('purchase_plan');
    }
}
