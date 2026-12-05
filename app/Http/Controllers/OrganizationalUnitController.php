<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Enums\RecordStatus;
use App\Http\Requests\StoreOrganizationalUnitRequest;
use App\Http\Requests\UpdateOrganizationalUnitRequest;
use App\Http\Resources\OrganizationalUnitResource;
use App\Models\OrganizationalUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class OrganizationalUnitController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewOrganizationalUnits->value, only: ['index']),
            new Middleware('can:'.PermissionName::ManageOrganizationalUnits->value, except: ['index']),
        ];
    }

    /**
     * Lista el catálogo de unidades organizativas.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->enum('status', RecordStatus::class);

        return Inertia::render('organizational-units/Index', [
            'organizationalUnits' => OrganizationalUnitResource::collection(
                OrganizationalUnit::query()
                    ->withCount(['users', 'purchasePlans'])
                    ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                        ->whereLike('name', "%{$search}%")
                        ->orWhereLike('code', "%{$search}%")))
                    ->when($status, fn ($query) => $query->where('is_active', $status->isActive()))
                    ->orderBy('name')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => [
                'search' => $search,
                'status' => $status?->value,
            ],
            'statuses' => RecordStatus::options(),
        ]);
    }

    /**
     * Formulario de creación de unidad organizativa.
     */
    public function create(): Response
    {
        return Inertia::render('organizational-units/Create');
    }

    /**
     * Guarda una nueva unidad organizativa.
     */
    public function store(StoreOrganizationalUnitRequest $request): RedirectResponse
    {
        OrganizationalUnit::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Unidad organizativa creada.']);

        return to_route('organizational-units.index');
    }

    /**
     * Formulario de edición de unidad organizativa.
     */
    public function edit(OrganizationalUnit $organizationalUnit): Response
    {
        return Inertia::render('organizational-units/Edit', [
            'organizationalUnit' => OrganizationalUnitResource::make($organizationalUnit),
        ]);
    }

    /**
     * Actualiza la unidad organizativa.
     */
    public function update(UpdateOrganizationalUnitRequest $request, OrganizationalUnit $organizationalUnit): RedirectResponse
    {
        $organizationalUnit->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Unidad organizativa actualizada.']);

        return to_route('organizational-units.index');
    }

    /**
     * Elimina la unidad organizativa (soft delete).
     */
    public function destroy(OrganizationalUnit $organizationalUnit): RedirectResponse
    {
        $organizationalUnit->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Unidad organizativa eliminada.']);

        return to_route('organizational-units.index');
    }
}
