<?php

namespace App\Concerns;

use App\Enums\RoleName;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

trait RoleValidationRules
{
    /**
     * El nombre se guarda en minúsculas (snake_case).
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('name'))) {
            $this->merge(['name' => Str::lower(trim($this->input('name')))]);
        }
    }

    /**
     * Los roles del sistema no cambian de nombre.
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    protected function roleRules(?Role $role = null): array
    {
        $isSystemRole = $role !== null && RoleName::tryFrom($role->name) !== null;

        return [
            'name' => [
                'required', 'string', 'max:100', 'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('roles', 'name')->ignore($role?->id),
                ...($isSystemRole ? [Rule::in([$role->name])] : []),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Usa minúsculas, números y guion bajo, empezando por una letra. Ej.: auditor_interno.',
            'name.in' => 'El nombre de un rol del sistema no se puede cambiar.',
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
