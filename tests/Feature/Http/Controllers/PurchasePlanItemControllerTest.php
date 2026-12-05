<?php

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\Product;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('adds a product line and stores its total', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();
    $product = Product::factory()->create();

    actingAs($requester)
        ->post(route('purchase-plans.items.store', $plan), [
            'product_id' => $product->id,
            'unit_price' => '4.50',
            'quantity' => 10,
        ])
        ->assertRedirect(route('purchase-plans.show', $plan));

    expect(PurchasePlanItem::sole())
        ->product_id->toBe($product->id)
        ->total->toBe('45.00');
});

it('rejects a product already in another plan of the same unit and year', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();
    $item = PurchasePlanItem::factory()->for($plan)->create();
    $secondPlan = PurchasePlan::factory()->for($unit)->create(['fiscal_year' => $plan->fiscal_year]);

    actingAs($requester)
        ->post(route('purchase-plans.items.store', $secondPlan), [
            'product_id' => $item->product_id,
            'unit_price' => '1.00',
            'quantity' => 1,
        ])
        ->assertSessionHasErrors([
            'product_id' => 'Este producto ya está en un plan de la unidad para este año. Edita esa línea para cambiar la cantidad o el precio.',
        ]);

    expect($secondPlan->items()->count())->toBe(0);
});

it('rejects inactive products', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();

    actingAs($requester)
        ->post(route('purchase-plans.items.store', $plan), [
            'product_id' => Product::factory()->inactive()->create()->id,
            'unit_price' => '1.00',
            'quantity' => 1,
        ])
        ->assertSessionHasErrors(['product_id' => 'El producto seleccionado no está habilitado en el catálogo.']);
});

it('returns 403 when adding products to a submitted plan', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->submitted()->create();

    actingAs($requester)
        ->post(route('purchase-plans.items.store', $plan), [
            'product_id' => Product::factory()->create()->id,
            'unit_price' => '1.00',
            'quantity' => 1,
        ])
        ->assertForbidden();

    expect($plan->items()->count())->toBe(0);
});

it('returns 404 for an item that belongs to another plan', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();
    $foreignItem = PurchasePlanItem::factory()->create();

    actingAs($requester)
        ->delete(route('purchase-plans.items.destroy', [$plan, $foreignItem]))
        ->assertNotFound();

    expect($foreignItem->fresh())->not->toBeNull();
});
