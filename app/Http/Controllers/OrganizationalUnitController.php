<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrganizationalUnitRequest;
use App\Http\Requests\UpdateOrganizationalUnitRequest;
use App\Models\OrganizationalUnit;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OrganizationalUnitController extends Controller
{
    /**
     * Lista el catálogo de unidades organizativas.
     */
    public function index(): Response
    {
        return Inertia::render('organizational-units/Index', [
            'organizationalUnits' => OrganizationalUnit::query()
                ->withCount(['users', 'purchasePlans'])
                ->orderBy('name')
                ->paginate(15),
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
            'organizationalUnit' => $organizationalUnit,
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
