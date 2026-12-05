<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\OrganizationalUnitResource;
use App\Http\Resources\UserResource;
use App\Models\OrganizationalUnit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewUsers->value, only: ['index']),
            new Middleware('can:'.PermissionName::ManageUsers->value, except: ['index']),
        ];
    }

    /**
     * Lista los usuarios con filtros por rol y unidad.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $role = $request->string('role')->trim()->value();
        $organizationalUnitId = $request->integer('organizational_unit_id') ?: null;

        return Inertia::render('users/Index', [
            'users' => UserResource::collection(
                User::query()
                    ->with(['roles:id,name', 'organizationalUnit:id,name,code'])
                    ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                        ->whereLike('name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%")))
                    ->when($role !== '', fn ($query) => $query->whereHas('roles', fn ($query) => $query->where('name', $role)))
                    ->when($organizationalUnitId, fn ($query) => $query->where('organizational_unit_id', $organizationalUnitId))
                    ->orderBy('name')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => [
                'search' => $search,
                'role' => $role !== '' ? $role : null,
                'organizational_unit_id' => $organizationalUnitId,
            ],
            'roles' => $this->roleOptions(Role::query()->orderBy('name')->get()),
            'organizationalUnits' => OrganizationalUnitResource::collection(OrganizationalUnit::query()->orderBy('name')->get()),
        ]);
    }

    /**
     * Formulario de creación de usuario.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('users/Create', $this->formOptions($request->user()));
    }

    /**
     * Crea el usuario ya verificado: lo registra un administrador.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create($request->safe()->except('role'));
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->syncRoles([$request->validated('role')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Usuario creado.']);

        return to_route('users.index');
    }

    /**
     * Formulario de edición de usuario.
     */
    public function edit(Request $request, User $user): Response
    {
        $this->ensureCanManage($request->user(), $user);

        $user->load(['roles:id,name', 'organizationalUnit:id,name,code']);

        return Inertia::render('users/Edit', [
            'user' => UserResource::make($user),
            ...$this->formOptions($request->user()),
        ]);
    }

    /**
     * Actualiza el usuario; contraseña vacía conserva la actual.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $user->fill($request->safe()->except(['role', 'password']));

        if ($request->filled('password')) {
            $user->password = $request->validated('password');
        }

        $user->save();
        $user->syncRoles([$request->validated('role')]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Usuario actualizado.']);

        return to_route('users.index');
    }

    /**
     * Elimina el usuario si no tiene planes registrados.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureCanManage($request->user(), $user);

        if ($request->user()->is($user)) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'No puedes eliminar tu propio usuario.']);

            return back();
        }

        // Los planes conservan a su creador (FK restrictiva).
        if ($user->createdPurchasePlans()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'El usuario creó planes de compra; no se puede eliminar.']);

            return back();
        }

        $user->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Usuario eliminado.']);

        return to_route('users.index');
    }

    /**
     * Solo un superadmin gestiona a otro superadmin.
     */
    private function ensureCanManage(User $actor, User $user): void
    {
        abort_if($user->hasRole(RoleName::Superadmin) && ! $actor->hasRole(RoleName::Superadmin), 403);
    }

    /**
     * Roles asignables y unidades activas para el formulario.
     *
     * @return array<string, mixed>
     */
    private function formOptions(User $actor): array
    {
        $roles = Role::query()
            ->when(! $actor->hasRole(RoleName::Superadmin), fn ($query) => $query->where('name', '!=', RoleName::Superadmin->value))
            ->orderBy('name')
            ->get();

        return [
            'roles' => $this->roleOptions($roles),
            'organizationalUnits' => OrganizationalUnitResource::collection(
                OrganizationalUnit::query()->active()->orderBy('name')->get()
            ),
            'requesterRole' => RoleName::Requester->value,
        ];
    }

    /**
     * @param  iterable<Role>  $roles
     * @return list<array{value: string, label: string}>
     */
    private function roleOptions(iterable $roles): array
    {
        $options = [];

        foreach ($roles as $role) {
            $options[] = ['value' => $role->name, 'label' => RoleName::labelFor($role->name)];
        }

        return $options;
    }
}
