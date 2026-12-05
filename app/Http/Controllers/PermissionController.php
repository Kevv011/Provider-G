<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Http\Resources\PermissionResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewPermissions->value, only: ['index']),
            new Middleware('can:'.PermissionName::ManagePermissions->value, except: ['index']),
        ];
    }

    /**
     * Lista los permisos con filtro por módulo.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $module = $request->string('module')->trim()->value();

        return Inertia::render('permissions/Index', [
            'permissions' => PermissionResource::collection(
                Permission::query()
                    ->withCount('roles')
                    ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
                    ->when($module !== '', fn ($query) => $query->whereLike('name', "{$module}.%"))
                    ->orderBy('name')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => [
                'search' => $search,
                'module' => $module !== '' ? $module : null,
            ],
            'modules' => Permission::query()
                ->pluck('name')
                ->map(fn (string $name): string => PermissionName::moduleOf($name))
                ->unique()
                ->sort()
                ->map(fn (string $module): array => ['value' => $module, 'label' => PermissionName::moduleLabel($module)])
                ->values(),
        ]);
    }

    /**
     * Formulario de creación de permiso.
     */
    public function create(): Response
    {
        return Inertia::render('permissions/Create');
    }

    /**
     * Crea un permiso para asignarlo a roles.
     */
    public function store(StorePermissionRequest $request): RedirectResponse
    {
        Permission::create(['name' => $request->validated('name')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Permiso creado.']);

        return to_route('permissions.index');
    }

    /**
     * Formulario de edición; los permisos del sistema no se editan.
     */
    public function edit(Permission $permission): Response
    {
        abort_if(PermissionName::tryFrom($permission->name) !== null, 403);

        return Inertia::render('permissions/Edit', [
            'permission' => PermissionResource::make($permission),
        ]);
    }

    /**
     * Actualiza el nombre del permiso.
     */
    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        $permission->update(['name' => $request->validated('name')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Permiso actualizado.']);

        return to_route('permissions.index');
    }

    /**
     * Elimina un permiso propio; los del sistema los usa el código.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        if (PermissionName::tryFrom($permission->name) !== null) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Los permisos del sistema no se pueden eliminar.']);

            return back();
        }

        $permission->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Permiso eliminado.']);

        return to_route('permissions.index');
    }
}
