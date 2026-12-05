<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchasePlanItemRequest;
use App\Http\Requests\UpdatePurchasePlanItemRequest;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class PurchasePlanItemController extends Controller
{
    /**
     * Agrega una línea de producto al plan.
     */
    public function store(StorePurchasePlanItemRequest $request, PurchasePlan $purchasePlan): RedirectResponse
    {
        $purchasePlan->items()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto agregado al plan.']);

        return to_route('purchase-plans.show', $purchasePlan);
    }

    /**
     * Actualiza una línea de producto del plan.
     */
    public function update(UpdatePurchasePlanItemRequest $request, PurchasePlan $purchasePlan, PurchasePlanItem $item): RedirectResponse
    {
        $item->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto actualizado.']);

        return to_route('purchase-plans.show', $purchasePlan);
    }

    /**
     * Quita una línea de producto del plan.
     */
    public function destroy(PurchasePlan $purchasePlan, PurchasePlanItem $item): RedirectResponse
    {
        Gate::authorize('update', $purchasePlan);
        abort_unless($purchasePlan->isEditable(), 403);

        $item->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto eliminado del plan.']);

        return to_route('purchase-plans.show', $purchasePlan);
    }
}
