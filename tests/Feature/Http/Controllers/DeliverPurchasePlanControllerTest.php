<?php

use App\Enums\PurchasePlanStatus;
use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('lets the purchasing admin mark a submitted plan as delivered', function () {
    $plan = PurchasePlan::factory()->submitted()->create();

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('purchase-plans.deliver', $plan))
        ->assertRedirect();

    expect($plan->fresh())
        ->status->toBe(PurchasePlanStatus::Delivered)
        ->delivered_at->not->toBeNull();
});

it('returns 403 when delivering a draft plan, even for the superadmin', function () {
    $plan = PurchasePlan::factory()->create();

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->post(route('purchase-plans.deliver', $plan))
        ->assertForbidden();

    expect($plan->fresh()->status)->toBe(PurchasePlanStatus::Draft);
});

it('returns 403 when a requester marks a plan as delivered', function () {
    $unit = OrganizationalUnit::factory()->create();
    $plan = PurchasePlan::factory()->for($unit)->submitted()->create();

    actingAs(User::factory()->for($unit)->withRole(RoleName::Requester)->create())
        ->post(route('purchase-plans.deliver', $plan))
        ->assertForbidden();
});
