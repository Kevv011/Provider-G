<?php

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->superadmin = User::factory()->withRole(RoleName::Superadmin)->create();
});

it('creates a custom role and redirects to its permissions', function () {
    actingAs($this->superadmin)
        ->post(route('roles.store'), ['name' => 'Auditor_Interno'])
        ->assertRedirect(route('roles.permissions.edit', Role::findByName('auditor_interno')));
});

it('does not rename system roles', function () {
    $role = Role::findByName(RoleName::Superadmin->value);

    actingAs($this->superadmin)
        ->put(route('roles.update', $role), ['name' => 'admin'])
        ->assertSessionHasErrors(['name' => 'El nombre de un rol del sistema no se puede cambiar.']);
});

it('does not delete system roles or roles with users', function () {
    $customRole = Role::create(['name' => 'auditor']);
    User::factory()->create()->assignRole($customRole);

    actingAs($this->superadmin)->delete(route('roles.destroy', Role::findByName(RoleName::Superadmin->value)));
    actingAs($this->superadmin)->delete(route('roles.destroy', $customRole));

    expect(Role::whereIn('name', [RoleName::Superadmin->value, 'auditor'])->count())->toBe(2);
});

it('syncs the permissions of a role', function () {
    $role = Role::create(['name' => 'auditor']);
    Permission::findOrCreate(PermissionName::ViewReports->value);
    Permission::findOrCreate(PermissionName::ViewProducts->value);
    $role->givePermissionTo(PermissionName::ViewProducts);

    actingAs($this->superadmin)
        ->put(route('roles.permissions.update', $role), ['permissions' => [PermissionName::ViewReports->value]])
        ->assertRedirect(route('roles.index'));

    expect($role->fresh()->permissions->pluck('name')->all())->toBe([PermissionName::ViewReports->value]);
});

it('returns 403 on the superadmin permissions page', function () {
    actingAs($this->superadmin)
        ->get(route('roles.permissions.edit', Role::findByName(RoleName::Superadmin->value)))
        ->assertForbidden();
});
