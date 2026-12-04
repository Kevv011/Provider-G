<?php

namespace App\Http\Controllers;

use App\Enums\PermissionName;
use App\Enums\PurchasePlanStatus;
use App\Http\Requests\StorePurchasePlanRequest;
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

        return Inertia::render('purchase-plans/Index', [
            'purchasePlans' => PurchasePlan::query()
                ->visibleTo($user)
                ->with('organizationalUnit:id,name,code')
                ->withCount('items')
                ->withSum('items as total_amount', 'total')
                ->when($fiscalYear, fn ($query) => $query->where('fiscal_year', $fiscalYear))
                ->when($organizationalUnitId, fn ($query) => $query->where('organizational_unit_id', $organizationalUnitId))
                ->orderByDesc('fiscal_year')
                ->paginate(15)
                ->withQueryString(),
            'filters' => [
                'fiscal_year' => $fiscalYear,
                'organizational_unit_id' => $organizationalUnitId,
            ],
            // Filtro por unidad solo para quien ve todos los planes.
            'organizationalUnits' => $user->can(PermissionName::ViewAllPurchasePlans)
                ? OrganizationalUnit::query()->orderBy('name')->get(['id', 'name', 'code'])
                : [],
            'statuses' => PurchasePlanStatus::options(),
        ]);
    }

    /**
     * Formulario de creación de plan de compra.
     */
    public function create(Request $request): Response
    {
        Gate::authorize('create', PurchasePlan::class);

        $user = $request->user();

        return Inertia::render('purchase-plans/Create', [
            'defaultFiscalYear' => now()->addYear()->year,
            'userOrganizationalUnit' => $user->organizationalUnit()->first(['id', 'name', 'code']),
            // Solo superadmin (sin unidad) elige la unidad del plan.
            'organizationalUnits' => $user->organizational_unit_id === null
                ? OrganizationalUnit::query()->active()->orderBy('name')->get(['id', 'name', 'code'])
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

        $purchasePlan->load([
            'organizationalUnit:id,name,code',
            'creator:id,name',
            'items' => fn ($query) => $query->with('product:id,name,unit_of_measure')->orderBy('id'),
        ]);

        return Inertia::render('purchase-plans/Show', [
            'purchasePlan' => $purchasePlan,
            'totalAmount' => $purchasePlan->items->sum(fn ($item) => (float) $item->total),
            'canUpdate' => Gate::allows('update', $purchasePlan),
            'statuses' => PurchasePlanStatus::options(),
            'products' => Product::query()
                ->active()
                ->orderBy('name')
                ->get(['id', 'name', 'unit_of_measure', 'reference_price']),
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
