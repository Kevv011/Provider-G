<?php

namespace App\Concerns;

use App\Enums\ImageFormat;
use App\Enums\UnitOfMeasure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait ProductValidationRules
{
    /**
     * La validación unique incluye productos eliminados.
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    protected function productRules(?int $productId = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('products', 'name')->ignore($productId),
            ],
            'unit_of_measure' => ['required', Rule::enum(UnitOfMeasure::class)],
            'reference_price' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'is_active' => ['required', 'boolean'],
            // Solo formatos que el servidor puede convertir a miniatura.
            'image' => ImageFormat::supported() === []
                ? ['prohibited']
                : ['nullable', 'image', 'mimes:'.implode(',', ImageFormat::supportedExtensions()), 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'unit_of_measure' => 'unidad de medida',
            'reference_price' => 'precio de referencia',
            'image' => 'imagen',
        ];
    }
}
