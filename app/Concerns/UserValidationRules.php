<?php

namespace App\Concerns;

use App\Enums\RoleName;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

trait UserValidationRules
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * En edición la contraseña es opcional: vacía conserva la actual.
     *
     * @return array<string, array<mixed>>
     */
    protected function userRules(?int $userId = null): array
    {
        return [
            ...$this->profileRules($userId),
            'password' => $userId === null
                ? $this->passwordRules()
                : ['nullable', 'string', Password::default(), 'confirmed'],
            'role' => [
                'required', 'string',
                Rule::exists('roles', 'name'),
                // Solo un superadmin puede asignar el rol superadmin.
                Rule::notIn($this->user()->hasRole(RoleName::Superadmin) ? [] : [RoleName::Superadmin->value]),
            ],
            'organizational_unit_id' => [
                Rule::requiredIf(fn (): bool => $this->input('role') === RoleName::Requester->value),
                'nullable', 'integer',
                Rule::exists('organizational_units', 'id')->where('is_active', true)->whereNull('deleted_at'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organizational_unit_id.required' => 'Un solicitante necesita una unidad organizativa para reportar sus planes.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'role' => 'rol',
            'organizational_unit_id' => 'unidad organizativa',
        ];
    }
}
