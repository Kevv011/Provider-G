<?php

namespace App\Http\Controllers;

use App\Enums\PurchasePlanStatus;
use App\Models\Product;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Resumen del ejercicio fiscal siguiente según lo visible para el usuario.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $fiscalYear = now()->addYear()->year;
        $canViewPlans = $user->can('viewAny', PurchasePlan::class);

        $plans = PurchasePlan::query()->visibleTo($user)->where('fiscal_year', $fiscalYear);

        return Inertia::render('Dashboard', [
            'fiscalYear' => $fiscalYear,
            'stats' => $canViewPlans ? [
                'plans' => (clone $plans)->count(),
                // Entregados también fueron enviados.
                'submitted_plans' => (clone $plans)
                    ->whereIn('status', [PurchasePlanStatus::Submitted, PurchasePlanStatus::Delivered])
                    ->count(),
                'total_amount' => (string) PurchasePlanItem::query()
                    ->whereIn('purchase_plan_id', (clone $plans)->select('id'))
                    ->sum('total'),
                'active_products' => Product::query()->active()->count(),
            ] : null,
        ]);
    }
}
