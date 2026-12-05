<?php

namespace App\Http\Resources;

use App\Enums\RoleName;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * @mixin Role
 */
class RoleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'label' => RoleName::labelFor($this->name),
            // Roles del enum: el código depende de su nombre.
            'is_system' => RoleName::tryFrom($this->name) !== null,
            'is_superadmin' => $this->name === RoleName::Superadmin->value,
            'users_count' => $this->whenCounted('users'),
            'permissions_count' => $this->whenCounted('permissions'),
            'permissions' => $this->whenLoaded('permissions', fn () => $this->permissions
                ->map(fn (Permission $permission): string => $permission->name)
                ->values()
                ->all()),
        ];
    }
}
