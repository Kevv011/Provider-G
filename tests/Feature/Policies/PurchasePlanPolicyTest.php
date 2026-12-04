<?php

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\User;

test('requester can view and update draft plans of their own unit only', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $ownPlan = PurchasePlan::factory()->for($unit)->create();
    $otherPlan = PurchasePlan::factory()->create();

    expect($requester->can('view', $ownPlan))->toBeTrue()
        ->and($requester->can('update', $ownPlan))->toBeTrue()
        ->and($requester->can('view', $otherPlan))->toBeFalse()
        ->and($requester->can('update', $otherPlan))->toBeFalse();
});

test('submitted plans cannot be updated or deleted by their unit', function () {
    $unit = OrganizationalUnit::factory()->create();
    $requester = User::factory()->for($unit)->withRole(RoleName::Requester)->create();
    $plan = PurchasePlan::factory()->for($unit)->submitted()->create();

    expect($requester->can('view', $plan))->toBeTrue()
        ->and($requester->can('update', $plan))->toBeFalse()
        ->and($requester->can('delete', $plan))->toBeFalse();
});

test('purchasing admin can view every plan but not modify them', function () {
    $admin = User::factory()->withRole(RoleName::PurchasingAdmin)->create();
    $plan = PurchasePlan::factory()->create();

    expect($admin->can('viewAny', PurchasePlan::class))->toBeTrue()
        ->and($admin->can('view', $plan))->toBeTrue()
        ->and($admin->can('create', PurchasePlan::class))->toBeFalse()
        ->and($admin->can('update', $plan))->toBeFalse();
});

test('superadmin is allowed every ability', function () {
    $superadmin = User::factory()->withRole(RoleName::Superadmin)->create();
    $plan = PurchasePlan::factory()->submitted()->create();

    expect($superadmin->can('update', $plan))->toBeTrue()
        ->and($superadmin->can('delete', $plan))->toBeTrue();
});

test('users without roles cannot list plans', function () {
    expect(User::factory()->create()->can('viewAny', PurchasePlan::class))->toBeFalse();
});
