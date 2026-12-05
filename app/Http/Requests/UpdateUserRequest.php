<?php

namespace App\Http\Requests;

use App\Concerns\UserValidationRules;
use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    use UserValidationRules;

    /**
     * Determina si el usuario puede realizar esta solicitud.
     */
    public function authorize(): bool
    {
        /** @var User $user */
        $user = $this->route('user');

        // Solo un superadmin edita a otro superadmin.
        return ! $user->hasRole(RoleName::Superadmin) || $this->user()->hasRole(RoleName::Superadmin);
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

        return $this->userRules($user->id);
    }
}
