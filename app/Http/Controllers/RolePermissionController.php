<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Http\Requests\UpdateRolePermissionsRequest;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\RoleResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ManageRoles->value),
        ];
    }

    /**
     * Permisos del rol agrupados por módulo.
     */
    public function edit(Role $role): Response
    {
        abort_if($role->name === RoleName::Superadmin->value, 403);

        $role->load('permissions:id,name');

        return Inertia::render('roles/Permissions', [
            'role' => RoleResource::make($role),
            'permissions' => PermissionResource::collection(Permission::query()->orderBy('name')->get()),
        ]);
    }

    /**
     * Sincroniza los permisos del rol.
     */
    public function update(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        $role->syncPermissions($request->validated('permissions'));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Permisos del rol actualizados.']);

        return to_route('roles.index');
    }
}
