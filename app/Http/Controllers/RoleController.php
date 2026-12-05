<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewRoles->value, only: ['index']),
            new Middleware('can:'.PermissionName::ManageRoles->value, except: ['index']),
        ];
    }

    /**
     * Lista los roles con su número de usuarios y permisos.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();

        return Inertia::render('roles/Index', [
            'roles' => RoleResource::collection(
                Role::query()
                    ->withCount(['users', 'permissions'])
                    ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
                    ->orderBy('name')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Formulario de creación de rol.
     */
    public function create(): Response
    {
        return Inertia::render('roles/Create');
    }

    /**
     * Crea el rol y lleva a asignarle permisos.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create(['name' => $request->validated('name')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Rol creado. Ahora asígnale permisos.']);

        return to_route('roles.permissions.edit', $role);
    }

    /**
     * Formulario de edición de rol.
     */
    public function edit(Role $role): Response
    {
        return Inertia::render('roles/Edit', [
            'role' => RoleResource::make($role),
        ]);
    }

    /**
     * Actualiza el nombre del rol.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $role->update(['name' => $request->validated('name')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Rol actualizado.']);

        return to_route('roles.index');
    }

    /**
     * Elimina un rol propio sin usuarios asignados.
     */
    public function destroy(Role $role): RedirectResponse
    {
        if (RoleName::tryFrom($role->name) !== null) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Los roles del sistema no se pueden eliminar.']);

            return back();
        }

        if ($role->users()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'El rol tiene usuarios asignados; reasígnalos antes de eliminarlo.']);

            return back();
        }

        $role->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Rol eliminado.']);

        return to_route('roles.index');
    }
}
