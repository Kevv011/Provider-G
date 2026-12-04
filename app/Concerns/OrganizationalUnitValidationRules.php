<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

trait OrganizationalUnitValidationRules
{
    /**
     * Convierte el código a mayúsculas antes de validar unique.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $code = Str::upper(trim($this->input('code')));

            $this->merge(['code' => $code === '' ? null : $code]);
        }
    }

    /**
     * La validación unique incluye unidades eliminadas.
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    protected function organizationalUnitRules(?int $organizationalUnitId = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('organizational_units', 'name')->ignore($organizationalUnitId),
            ],
            'code' => [
                'nullable', 'string', 'max:20', 'alpha_dash:ascii',
                Rule::unique('organizational_units', 'code')->ignore($organizationalUnitId),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
