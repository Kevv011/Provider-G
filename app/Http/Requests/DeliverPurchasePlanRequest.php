<?php

namespace App\Http\Requests;

use App\Models\PurchasePlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DeliverPurchasePlanRequest extends FormRequest
{
    /**
     * Solo planes enviados; aplica también a superadmin.
     */
    public function authorize(): bool
    {
        /** @var PurchasePlan $purchasePlan */
        $purchasePlan = $this->route('purchase_plan');

        return $purchasePlan->isDeliverable()
            && $this->user()->can('deliver', $purchasePlan);
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
