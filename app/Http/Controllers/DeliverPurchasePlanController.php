<?php

namespace App\Http\Controllers;

use App\Enums\PurchasePlanStatus;
use App\Http\Requests\DeliverPurchasePlanRequest;
use App\Models\PurchasePlan;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class DeliverPurchasePlanController extends Controller
{
    /**
     * Marca el plan enviado como entregado.
     */
    public function __invoke(DeliverPurchasePlanRequest $request, PurchasePlan $purchasePlan): RedirectResponse
    {
        $purchasePlan->update([
            'status' => PurchasePlanStatus::Delivered,
            'delivered_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Plan {$purchasePlan->fiscal_year} marcado como entregado."]);

        return back();
    }
}
