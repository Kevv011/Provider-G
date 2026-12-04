<?php

namespace App\Http\Requests;

use App\Models\PurchasePlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchasePlanRequest extends FormRequest
{
    /**
     * Determina si el usuario puede realizar esta solicitud.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', PurchasePlan::class);
    }

    /**
     * Los usuarios con unidad siempre reportan para ella.
     */
    protected function prepareForValidation(): void
    {
        if ($this->user()->organizational_unit_id !== null) {
            $this->merge(['organizational_unit_id' => $this->user()->organizational_unit_id]);
        }
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'organizational_unit_id' => [
                'required', 'integer',
                Rule::exists('organizational_units', 'id')->where('is_active', true)->whereNull('deleted_at'),
            ],
            'fiscal_year' => [
                'required', 'integer', 'min:'.now()->year, 'max:'.now()->addYears(5)->year,
                Rule::unique('purchase_plans', 'fiscal_year')
                    ->where('organizational_unit_id', $this->integer('organizational_unit_id')),
            ],
        ];
    }

    /**
     * Mensajes personalizados de validación.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fiscal_year.unique' => 'Tu unidad ya tiene un plan de compra para este año. Ábrelo desde el listado para agregar productos.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'organizational_unit_id' => 'unidad organizativa',
            'fiscal_year' => 'año fiscal',
        ];
    }
}
