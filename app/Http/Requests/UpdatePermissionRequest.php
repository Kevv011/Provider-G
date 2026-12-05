<?php

namespace App\Http\Requests;

use App\Concerns\PermissionValidationRules;
use App\Enums\PermissionName;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Permission\Models\Permission;

class UpdatePermissionRequest extends FormRequest
{
    use PermissionValidationRules;

    /**
     * Determina si el usuario puede realizar esta solicitud.
     */
    public function authorize(): bool
    {
        // Los permisos del sistema no se editan.
        return PermissionName::tryFrom($this->permission()->name) === null;
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->permissionRules($this->permission());
    }

    /**
     * Permiso resuelto desde la ruta.
     */
    private function permission(): Permission
    {
        /** @var Permission */
        return $this->route('permission');
    }
}
