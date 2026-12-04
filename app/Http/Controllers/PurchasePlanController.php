<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Http\Requests\StorePurchasePlanRequest;
use App\Http\Resources\OrganizationalUnitResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\PurchasePlanResource;
use App\Models\OrganizationalUnit;
use App\Models\Product;
use App\Models\PurchasePlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PurchasePlanController extends Controller
{
    /**
     * Lista los planes visibles para el usuario.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', PurchasePlan::class);

        $user = $request->user();
        $fiscalYear = $request->integer('fiscal_year') ?: null;
        $organizationalUnitId = $request->integer('organizational_unit_id') ?: null;
        $canViewAll = $user->can(PermissionName::ViewAllPurchasePlans);

        return Inertia::render('purchase-plans/Index', [
            'purchasePlans' => PurchasePlanResource::collection(
                PurchasePlan::query()
                    ->visibleTo($user)
                    ->with('organizationalUnit:id,name,code')
                    ->withCount('items')
                    ->withSum('items as total_amount', 'total')
                    ->when($fiscalYear, fn ($query) => $query->where('fiscal_year', $fiscalYear))
                    ->when($canViewAll && $organizationalUnitId, fn ($query) => $query->where('organizational_unit_id', $organizationalUnitId))
                    ->orderByDesc('fiscal_year')
                    ->orderBy('organizational_unit_id')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => [
                'fiscal_year' => $fiscalYear,
                'organizational_unit_id' => $organizationalUnitId,
            ],
            'fiscalYears' => PurchasePlan::query()->visibleTo($user)->distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year'),
            // Filtro por unidad solo para quien ve todos los planes.
            'organizationalUnits' => $canViewAll
                ? OrganizationalUnitResource::collection(OrganizationalUnit::query()->orderBy('name')->get())
                : [],
        ]);
    }

    /**
     * Formulario de creación de plan de compra.
     */
    public function create(Request $request): Response
    {
        Gate::authorize('create', PurchasePlan::class);

        $user = $request->user();
        $user->load('organizationalUnit');

        return Inertia::render('purchase-plans/Create', [
            'fiscalYears' => range(now()->year, now()->addYears(5)->year),
            'defaultFiscalYear' => now()->addYear()->year,
            'userOrganizationalUnit' => $user->organizationalUnit
                ? OrganizationalUnitResource::make($user->organizationalUnit)
                : null,
            // Solo un usuario sin unidad (superadmin) elige la unidad del plan.
            'organizationalUnits' => $user->organizational_unit_id === null
                ? OrganizationalUnitResource::collection(OrganizationalUnit::query()->active()->orderBy('name')->get())
                : [],
        ]);
    }

    /**
     * Guarda un nuevo plan de compra.
     */
    public function store(StorePurchasePlanRequest $request): RedirectResponse
    {
        $purchasePlan = PurchasePlan::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plan de compra creado.']);

        return to_route('purchase-plans.show', $purchasePlan);
    }

    /**
     * Muestra el plan con sus líneas y totales.
     */
    public function show(PurchasePlan $purchasePlan): Response
    {
        Gate::authorize('view', $purchasePlan);

        $purchasePlan
            ->load([
                'organizationalUnit',
                'creator',
                'items' => fn ($query) => $query->with('product')->orderBy('id'),
            ])
            ->loadSum('items as total_amount', 'total');

        return Inertia::render('purchase-plans/Show', [
            'purchasePlan' => PurchasePlanResource::make($purchasePlan),
            'canUpdate' => Gate::allows('update', $purchasePlan),
            'products' => ProductResource::collection(Product::query()->active()->orderBy('name')->get()),
        ]);
    }

    /**
     * Elimina el plan y sus líneas.
     */
    public function destroy(PurchasePlan $purchasePlan): RedirectResponse
    {
        Gate::authorize('delete', $purchasePlan);

        $purchasePlan->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plan de compra eliminado.']);

        return to_route('purchase-plans.index');
    }
}
