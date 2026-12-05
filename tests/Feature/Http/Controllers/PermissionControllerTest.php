<?php

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\User;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->superadmin = User::factory()->withRole(RoleName::Superadmin)->create();
});

it('creates a permission in module.action format', function () {
    actingAs($this->superadmin)
        ->post(route('permissions.store'), ['name' => 'Reports.Export'])
        ->assertRedirect(route('permissions.index'));

    expect(Permission::where('name', 'reports.export')->exists())->toBeTrue();
});

it('rejects names outside the module.action format', function () {
    actingAs($this->superadmin)
        ->post(route('permissions.store'), ['name' => 'export reports'])
        ->assertSessionHasErrors(['name' => 'Usa el formato modulo.accion en minúsculas. Ej.: reports.export.']);
});

it('protects system permissions from edits and deletion', function () {
    $permission = Permission::findOrCreate(PermissionName::ViewProducts->value);

    actingAs($this->superadmin)
        ->put(route('permissions.update', $permission), ['name' => 'products.read'])
        ->assertForbidden();

    actingAs($this->superadmin)->delete(route('permissions.destroy', $permission));

    expect($permission->fresh()->name)->toBe(PermissionName::ViewProducts->value);
});
