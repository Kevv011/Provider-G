<?php

namespace App\Http\Requests;

use App\Enums\RoleName;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UpdateRolePermissionsRequest extends FormRequest
{
    /**
     * Superadmin tiene acceso total: no se le asignan permisos.
     */
    public function authorize(): bool
    {
        /** @var Role $role */
        $role = $this->route('role');

        return $role->name !== RoleName::Superadmin->value;
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'permissions' => ['present', 'array'],
            'permissions.*' => ['string', 'distinct', Rule::exists('permissions', 'name')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'permissions' => 'permisos',
            'permissions.*' => 'permiso',
        ];
    }
}
