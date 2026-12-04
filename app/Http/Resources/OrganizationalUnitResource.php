<?php

namespace App\Http\Resources;

use App\Models\OrganizationalUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OrganizationalUnit
 */
class OrganizationalUnitResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'is_active' => $this->is_active,
            'users_count' => $this->whenCounted('users'),
            'purchase_plans_count' => $this->whenCounted('purchasePlans'),
        ];
    }
}
