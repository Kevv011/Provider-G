<?php

namespace App\Http\Controllers;

use App\Enums\PurchasePlanStatus;
use App\Http\Requests\SubmitPurchasePlanRequest;
use App\Models\PurchasePlan;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class SubmitPurchasePlanController extends Controller
{
    /**
     * Envía el plan: pasa de borrador a enviado y queda de solo lectura.
     */
    public function __invoke(SubmitPurchasePlanRequest $request, PurchasePlan $purchasePlan): RedirectResponse
    {
        $purchasePlan->update([
            'status' => PurchasePlanStatus::Submitted,
            'submitted_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plan de compra enviado.']);

        return to_route('purchase-plans.show', $purchasePlan);
    }
}
