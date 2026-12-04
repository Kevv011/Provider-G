<?php

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('stores the code in uppercase', function () {
    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('organizational-units.store'), [
            'name' => 'Dirección de Política Comercial',
            'code' => ' dpc ',
            'is_active' => true,
        ])
        ->assertRedirect(route('organizational-units.index'));

    expect(OrganizationalUnit::sole()->code)->toBe('DPC');
});

it('rejects a code that only differs in case from an existing one', function () {
    OrganizationalUnit::factory()->create(['code' => 'DPC']);

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('organizational-units.store'), [
            'name' => 'Otra dirección',
            'code' => 'dpc',
            'is_active' => true,
        ])
        ->assertSessionHasErrors(['code' => 'El código ya está registrado.']);
});
