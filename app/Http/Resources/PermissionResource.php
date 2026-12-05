<?php

namespace App\Http\Resources;

use App\Enums\PermissionName;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Permission;

/**
 * @mixin Permission
 */
class PermissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $module = PermissionName::moduleOf($this->name);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'label' => PermissionName::labelFor($this->name),
            'module' => $module,
            'module_label' => PermissionName::moduleLabel($module),
            // Permisos del enum: el código depende de su nombre.
            'is_system' => PermissionName::tryFrom($this->name) !== null,
            'roles_count' => $this->whenCounted('roles'),
        ];
    }
}
