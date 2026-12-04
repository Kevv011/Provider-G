<?php

namespace App\Http\Resources;

use App\Enums\MediaCollectionName;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'unit_of_measure' => [
                'value' => $this->unit_of_measure->value,
                'label' => $this->unit_of_measure->label(),
            ],
            'reference_price' => $this->reference_price,
            'is_active' => $this->is_active,
            // Solo si se cargó la relación media, para evitar N+1.
            'image_url' => $this->whenLoaded('media', fn () => $this->getFirstMediaUrl(MediaCollectionName::ProductImage->value) ?: null),
            'thumb_url' => $this->whenLoaded('media', fn () => $this->getFirstMediaUrl(MediaCollectionName::ProductImage->value, 'thumb') ?: null),
        ];
    }
}
