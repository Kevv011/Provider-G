<?php

namespace App\Http\Resources;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'organizational_unit_id' => $this->whenHas('organizational_unit_id'),
            'organizational_unit' => OrganizationalUnitResource::make($this->whenLoaded('organizationalUnit')),
            'roles' => $this->whenLoaded('roles', fn () => $this->getRoleNames()
                ->map(fn (string $name): array => ['value' => $name, 'label' => RoleName::labelFor($name)])
                ->values()
                ->all()),
            'created_plans_count' => $this->whenCounted('createdPurchasePlans'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
