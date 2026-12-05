<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

trait PermissionValidationRules
{
    /**
     * El nombre se guarda en minúsculas (modulo.accion).
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('name'))) {
            $this->merge(['name' => Str::lower(trim($this->input('name')))]);
        }
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    protected function permissionRules(?Permission $permission = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100', 'regex:/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/',
                Rule::unique('permissions', 'name')->ignore($permission),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Usa el formato modulo.accion en minúsculas. Ej.: reports.export.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'nombre'];
    }
}
