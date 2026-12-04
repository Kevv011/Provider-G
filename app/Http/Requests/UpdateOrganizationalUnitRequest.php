<?php

namespace App\Http\Requests;

use App\Concerns\OrganizationalUnitValidationRules;
use App\Models\OrganizationalUnit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizationalUnitRequest extends FormRequest
{
    use OrganizationalUnitValidationRules;

    /**
     * Determina si el usuario puede realizar esta solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación de la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var OrganizationalUnit $organizationalUnit */
        $organizationalUnit = $this->route('organizational_unit');

        return $this->organizationalUnitRules($organizationalUnit->id);
    }
}
