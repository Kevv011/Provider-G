<?php

namespace App\Http\Resources;

use App\Models\PurchasePlan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PurchasePlan
 */
class PurchasePlanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fiscal_year' => $this->fiscal_year,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'organizational_unit' => OrganizationalUnitResource::make($this->whenLoaded('organizationalUnit')),
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'items' => PurchasePlanItemResource::collection($this->whenLoaded('items')),
            'items_count' => $this->whenCounted('items'),
            // Suma de withSum('items as total_amount', 'total').
            'total_amount' => $this->whenHas('total_amount', fn (?string $value) => $value ?? '0.00'),
        ];
    }
}
