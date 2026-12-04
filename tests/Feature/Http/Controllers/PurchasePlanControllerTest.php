<?php

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;

it('lists only the plans of the requester unit', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $ownPlan = PurchasePlan::factory()->for($unit)->create();
    PurchasePlan::factory()->create();

    actingAs($requester)
        ->get(route('purchase-plans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('purchase-plans/Index')
            ->has('purchasePlans.data', 1)
            ->where('purchasePlans.data.0.id', $ownPlan->id));
});

it('creates the plan for the requester unit even if another unit is sent', function () {
    $unit = OrganizationalUnit::factory()->create();
    $otherUnit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();

    actingAs($requester)
        ->post(route('purchase-plans.store'), [
            'organizational_unit_id' => $otherUnit->id,
            'fiscal_year' => now()->addYear()->year,
        ])
        ->assertRedirect();

    expect(PurchasePlan::sole())
        ->organizational_unit_id->toBe($unit->id)
        ->created_by->toBe($requester->id);
});

it('rejects a second plan for the same unit and fiscal year', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();

    actingAs($requester)
        ->post(route('purchase-plans.store'), ['fiscal_year' => $plan->fiscal_year])
        ->assertSessionHasErrors([
            'fiscal_year' => 'Tu unidad ya tiene un plan de compra para este año. Ábrelo desde el listado para agregar productos.',
        ]);

    expect(PurchasePlan::count())->toBe(1);
});

it('returns 403 when a requester opens a plan of another unit', function () {
    $requester = User::factory()->for(OrganizationalUnit::factory())->withRole(RoleName::Requester)->create();
    $otherPlan = PurchasePlan::factory()->create();

    actingAs($requester)
        ->get(route('purchase-plans.show', $otherPlan))
        ->assertForbidden();
});
