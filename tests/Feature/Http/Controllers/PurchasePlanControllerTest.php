<?php

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\Product;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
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

it('allows several plans for the same unit and fiscal year', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();

    actingAs($requester)
        ->post(route('purchase-plans.store'), ['fiscal_year' => $plan->fiscal_year])
        ->assertSessionHasNoErrors();

    expect(PurchasePlan::count())->toBe(2);
});

it('rejects fiscal years more than three years ahead', function () {
    $requester = User::factory()->for(OrganizationalUnit::factory())->withRole(RoleName::Requester)->create();

    actingAs($requester)
        ->post(route('purchase-plans.store'), ['fiscal_year' => now()->addYears(4)->year])
        ->assertSessionHasErrors('fiscal_year');
});

it('hides products already used by the unit in another plan of the same year', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->create();
    PurchasePlanItem::factory()->for($plan)->create();
    $secondPlan = PurchasePlan::factory()->for($unit)->create(['fiscal_year' => $plan->fiscal_year]);
    $freeProduct = Product::factory()->create();

    actingAs($requester)
        ->get(route('purchase-plans.show', $secondPlan))
        ->assertInertia(fn (Assert $page) => $page
            ->has('availableProducts', 1)
            ->where('availableProducts.0.id', $freeProduct->id));
});

it('lists delivered plans last', function () {
    $delivered = PurchasePlan::factory()->delivered()->create(['fiscal_year' => now()->addYear()->year]);
    $draft = PurchasePlan::factory()->create(['fiscal_year' => now()->year]);

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->get(route('purchase-plans.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchasePlans.data.0.id', $draft->id)
            ->where('purchasePlans.data.1.id', $delivered->id));
});

it('returns 403 when a requester opens a plan of another unit', function () {
    $requester = User::factory()->for(OrganizationalUnit::factory())->withRole(RoleName::Requester)->create();
    $otherPlan = PurchasePlan::factory()->create();

    actingAs($requester)
        ->get(route('purchase-plans.show', $otherPlan))
        ->assertForbidden();
});
