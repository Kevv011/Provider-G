<?php

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\PurchasePlan;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

// Usuario que gestiona usuarios sin ser superadmin.
function userManager(): User
{
    $user = User::factory()->create();

    foreach ([PermissionName::ViewUsers, PermissionName::ManageUsers] as $permission) {
        Permission::findOrCreate($permission->value);
    }

    return $user->givePermissionTo([PermissionName::ViewUsers, PermissionName::ManageUsers]);
}

it('returns 403 on the user list without the view permission', function () {
    actingAs(User::factory()->withRole(RoleName::Requester)->create())
        ->get(route('users.index'))
        ->assertForbidden();
});

it('filters users by role', function () {
    User::factory()->withRole(RoleName::Requester)->create(['name' => 'Solicitante']);
    User::factory()->withRole(RoleName::PurchasingAdmin)->create(['name' => 'Compras']);

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->get(route('users.index', ['role' => RoleName::Requester->value]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('users/Index')
            ->has('users.data', 1)
            ->where('users.data.0.name', 'Solicitante'));
});

it('creates a verified user with role and unit', function () {
    $unit = OrganizationalUnit::factory()->create();
    User::factory()->withRole(RoleName::Requester)->create();

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->post(route('users.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@provider.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => RoleName::Requester->value,
            'organizational_unit_id' => $unit->id,
        ])
        ->assertRedirect(route('users.index'));

    $user = User::firstWhere('email', 'ana@provider.com');

    expect($user)
        ->organizational_unit_id->toBe($unit->id)
        ->email_verified_at->not->toBeNull()
        ->and($user->hasRole(RoleName::Requester))->toBeTrue();
});

it('requires a unit for requesters', function () {
    User::factory()->withRole(RoleName::Requester)->create();

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->post(route('users.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@provider.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => RoleName::Requester->value,
        ])
        ->assertSessionHasErrors(['organizational_unit_id' => 'Un solicitante necesita una unidad organizativa para reportar sus planes.']);
});

it('keeps the current password when the field is empty', function () {
    $user = User::factory()->withRole(RoleName::PurchasingAdmin)->create();
    $passwordHash = $user->password;

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->put(route('users.update', $user), [
            'name' => 'Nombre nuevo',
            'email' => $user->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => RoleName::PurchasingAdmin->value,
        ])
        ->assertRedirect(route('users.index'));

    expect($user->fresh())
        ->name->toBe('Nombre nuevo')
        ->password->toBe($passwordHash);
});

it('prevents a non superadmin from assigning the superadmin role', function () {
    User::factory()->withRole(RoleName::Superadmin)->create();

    actingAs(userManager())
        ->post(route('users.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@provider.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => RoleName::Superadmin->value,
        ])
        ->assertSessionHasErrors('role');
});

it('prevents a non superadmin from editing a superadmin', function () {
    $superadmin = User::factory()->withRole(RoleName::Superadmin)->create();

    actingAs(userManager())
        ->get(route('users.edit', $superadmin))
        ->assertForbidden();
});

it('does not delete the current user', function () {
    $superadmin = User::factory()->withRole(RoleName::Superadmin)->create();

    actingAs($superadmin)
        ->delete(route('users.destroy', $superadmin))
        ->assertRedirect();

    expect($superadmin->fresh())->not->toBeNull();
});

it('does not delete users who created purchase plans', function () {
    $creator = User::factory()->create();
    PurchasePlan::factory()->create(['created_by' => $creator->id]);

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->delete(route('users.destroy', $creator))
        ->assertRedirect();

    expect($creator->fresh())->not->toBeNull();
});
