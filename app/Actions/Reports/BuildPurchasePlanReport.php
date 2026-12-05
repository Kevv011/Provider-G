<?php

namespace App\Actions\Reports;

use App\Enums\PurchasePlanStatus;
use App\Enums\UnitOfMeasure;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use App\Models\User;
use Carbon\CarbonImmutable;

// Datos del reporte de planes: totales por año, por unidad y por producto (guía: costo por producto y por año).
class BuildPurchasePlanReport
{
    /**
     * Filtra por fecha de registro del plan dentro del rango.
     *
     * @param  list<int>  $organizationalUnitIds
     * @return array{
     *     date_from: CarbonImmutable,
     *     date_to: CarbonImmutable,
     *     include_drafts: bool,
     *     units: list<array{code: string|null, name: string}>,
     *     plans: list<array{fiscal_year: int, unit: string, status: string, items_count: int, total: float, created_at: CarbonImmutable|null}>,
     *     by_year: list<array{fiscal_year: int, plans_count: int, total: float}>,
     *     by_unit: list<array{unit: string, plans_count: int, total: float}>,
     *     by_product: list<array{fiscal_year: int, subtotal: float, products: list<array{name: string, unit_of_measure: string, quantity: int, total: float}>}>,
     *     plans_count: int,
     *     grand_total: float
     * }
     */
    public function handle(User $user, CarbonImmutable $dateFrom, CarbonImmutable $dateTo, array $organizationalUnitIds, bool $includeDrafts): array
    {
        $plans = PurchasePlan::query()
            ->visibleTo($user)
            ->whereIn('organizational_unit_id', $organizationalUnitIds)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->when(! $includeDrafts, fn ($query) => $query->where('status', '!=', PurchasePlanStatus::Draft))
            ->with('organizationalUnit:id,name,code')
            ->withCount('items')
            ->withSum('items as total_amount', 'total')
            ->orderBy('fiscal_year')
            ->orderBy('organizational_unit_id')
            ->get();

        $planRows = $plans->map(fn (PurchasePlan $plan): array => [
            'fiscal_year' => $plan->fiscal_year,
            'unit' => $plan->organizationalUnit->name,
            'status' => $plan->status->label(),
            'items_count' => (int) $plan->getAttribute('items_count'),
            'total' => (float) $plan->getAttribute('total_amount'),
            'created_at' => $plan->created_at?->toImmutable(),
        ]);

        $byYear = $planRows->groupBy('fiscal_year')
            ->map(fn ($rows, $year): array => [
                'fiscal_year' => (int) $year,
                'plans_count' => $rows->count(),
                'total' => (float) $rows->sum('total'),
            ])
            ->values();

        $byUnit = $planRows->groupBy('unit')
            ->map(fn ($rows, $unit): array => [
                'unit' => (string) $unit,
                'plans_count' => $rows->count(),
                'total' => (float) $rows->sum('total'),
            ])
            ->sortBy('unit')
            ->values();

        $productRows = PurchasePlanItem::query()
            ->join('purchase_plans', 'purchase_plans.id', '=', 'purchase_plan_items.purchase_plan_id')
            ->join('products', 'products.id', '=', 'purchase_plan_items.product_id')
            ->whereIn('purchase_plan_items.purchase_plan_id', $plans->modelKeys())
            ->groupBy('purchase_plans.fiscal_year', 'products.id', 'products.name', 'products.unit_of_measure')
            ->orderBy('purchase_plans.fiscal_year')
            ->orderBy('products.name')
            ->selectRaw('purchase_plans.fiscal_year, products.name, products.unit_of_measure, sum(purchase_plan_items.quantity) as quantity, sum(purchase_plan_items.total) as total')
            ->toBase()
            ->get();

        $byProduct = $productRows->groupBy('fiscal_year')
            ->map(fn ($rows, $year): array => [
                'fiscal_year' => (int) $year,
                'subtotal' => (float) $rows->sum('total'),
                'products' => array_values($rows->map(fn (object $row): array => [
                    'name' => (string) $row->name,
                    'unit_of_measure' => UnitOfMeasure::tryFrom((string) $row->unit_of_measure)?->label() ?? (string) $row->unit_of_measure,
                    'quantity' => (int) $row->quantity,
                    'total' => (float) $row->total,
                ])->all()),
            ])
            ->values();

        $units = OrganizationalUnit::withTrashed()
            ->whereIn('id', $organizationalUnitIds)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn (OrganizationalUnit $unit): array => ['code' => $unit->code, 'name' => $unit->name]);

        return [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'include_drafts' => $includeDrafts,
            'units' => array_values($units->all()),
            'plans' => array_values($planRows->all()),
            'by_year' => array_values($byYear->all()),
            'by_unit' => array_values($byUnit->all()),
            'by_product' => array_values($byProduct->all()),
            'plans_count' => $planRows->count(),
            'grand_total' => (float) $planRows->sum('total'),
        ];
    }
}
