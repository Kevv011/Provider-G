<?php

namespace App\Http\Requests;

use App\Enums\PermissionName;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchasePlanReportRequest extends FormRequest
{
    /**
     * El permiso se valida en el controlador.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Sin permiso de ver todo, el reporte es siempre de la unidad del usuario.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->canSelectUnits()) {
            $unitId = $this->user()->organizational_unit_id;

            $this->merge(['organizational_unit_ids' => $unitId === null ? [] : [$unitId]]);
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
            'date_from' => ['required', 'date_format:Y-m-d'],
            'date_to' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'organizational_unit_ids' => ['required', 'array', 'min:1'],
            'organizational_unit_ids.*' => ['integer', 'distinct', Rule::exists('organizational_units', 'id')],
            'include_drafts' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organizational_unit_ids.required' => $this->canSelectUnits()
                ? 'Selecciona al menos una unidad organizativa.'
                : 'Tu usuario no tiene una unidad organizativa asignada.',
            'date_to.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date_from' => 'fecha inicial',
            'date_to' => 'fecha final',
            'organizational_unit_ids' => 'unidades organizativas',
            'organizational_unit_ids.*' => 'unidad organizativa',
        ];
    }

    /**
     * Admin y superadmin eligen una o más unidades.
     */
    public function canSelectUnits(): bool
    {
        return $this->user()->can(PermissionName::ViewAllPurchasePlans);
    }

    public function dateFrom(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d', $this->validated('date_from'))->startOfDay();
    }

    public function dateTo(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d', $this->validated('date_to'))->endOfDay();
    }

    /**
     * @return list<int>
     */
    public function organizationalUnitIds(): array
    {
        return array_values(array_map('intval', $this->validated('organizational_unit_ids')));
    }

    public function includeDrafts(): bool
    {
        return $this->boolean('include_drafts');
    }

    /**
     * Parámetros normalizados para reconstruir la URL del PDF.
     *
     * @return array<string, mixed>
     */
    public function reportParameters(): array
    {
        return [
            'date_from' => $this->validated('date_from'),
            'date_to' => $this->validated('date_to'),
            'organizational_unit_ids' => $this->organizationalUnitIds(),
            'include_drafts' => (int) $this->includeDrafts(),
        ];
    }
}
