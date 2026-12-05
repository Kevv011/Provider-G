<?php

use App\Enums\PurchasePlanStatus;
use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('submits a draft plan with items and locks it', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();
    PurchasePlanItem::factory()->for($plan)->create();

    actingAs($requester)
        ->post(route('purchase-plans.submit', $plan))
        ->assertRedirect(route('purchase-plans.show', $plan));

    expect($plan->fresh())
        ->status->toBe(PurchasePlanStatus::Submitted)
        ->submitted_at->not->toBeNull();
});

it('rejects submitting a plan without items', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();

    actingAs($requester)
        ->post(route('purchase-plans.submit', $plan))
        ->assertSessionHasErrors(['items' => 'Agrega al menos un producto antes de enviar el plan.']);

    expect($plan->fresh()->status)->toBe(PurchasePlanStatus::Draft);
});

it('returns 403 when submitting a plan of another unit', function () {
    $requester = User::factory()->for(OrganizationalUnit::factory())->withRole(RoleName::Requester)->create();
    $otherPlan = PurchasePlan::factory()->create();
    PurchasePlanItem::factory()->for($otherPlan)->create();

    actingAs($requester)
        ->post(route('purchase-plans.submit', $otherPlan))
        ->assertForbidden();
});

it('keeps submitted plans read-only even for the superadmin', function () {
    $superadmin = User::factory()->withRole(RoleName::Superadmin)->create();
    $plan = PurchasePlan::factory()->submitted()->create();
    $item = PurchasePlanItem::factory()->for($plan)->create();

    actingAs($superadmin)
        ->post(route('purchase-plans.submit', $plan))
        ->assertForbidden();

    actingAs($superadmin)
        ->delete(route('purchase-plans.items.destroy', ['purchase_plan' => $plan, 'item' => $item]))
        ->assertForbidden();

    actingAs($superadmin)
        ->delete(route('purchase-plans.destroy', $plan))
        ->assertForbidden();

    expect($item->fresh())->not->toBeNull();
});
