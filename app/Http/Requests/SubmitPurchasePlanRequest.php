<?php

namespace App\Http\Requests;

use App\Models\PurchasePlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SubmitPurchasePlanRequest extends FormRequest
{
    /**
     * Un plan enviado es de solo lectura, incluso para superadmin.
     */
    public function authorize(): bool
    {
        return $this->purchasePlan()->isEditable()
            && $this->user()->can('submit', $this->purchasePlan());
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

    /**
     * No se envía un plan sin productos.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->purchasePlan()->items()->exists()) {
                    $validator->errors()->add('items', 'Agrega al menos un producto antes de enviar el plan.');
                }
            },
        ];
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
