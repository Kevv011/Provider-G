<?php

namespace App\Http\Resources;

use App\Models\PurchasePlanItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PurchasePlanItem
 */
class PurchasePlanItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product' => ProductResource::make($this->whenLoaded('product')),
            'unit_price' => $this->unit_price,
            'quantity' => $this->quantity,
            'total' => $this->total,
        ];
    }
}
