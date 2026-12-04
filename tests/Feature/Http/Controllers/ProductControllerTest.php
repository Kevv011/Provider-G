<?php

use App\Enums\RoleName;
use App\Enums\UnitOfMeasure;
use App\Models\Product;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('returns 403 on the catalog for users without the view permission', function () {
    actingAs(User::factory()->withRole(RoleName::Requester)->create())
        ->get(route('products.index'))
        ->assertForbidden();
});

it('creates a product with a valid unit of measure', function () {
    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('products.store'), [
            'name' => 'CLIP #1 CAJA',
            'unit_of_measure' => UnitOfMeasure::Box->value,
            'reference_price' => '1.25',
            'is_active' => true,
        ])
        ->assertRedirect(route('products.index'));

    expect(Product::sole())
        ->name->toBe('CLIP #1 CAJA')
        ->unit_of_measure->toBe(UnitOfMeasure::Box);
});

it('rejects a unit of measure outside the enum', function () {
    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('products.store'), [
            'name' => 'CLIP #1 CAJA',
            'unit_of_measure' => 'GALON',
            'is_active' => true,
        ])
        ->assertSessionHasErrors(['unit_of_measure' => 'El valor seleccionado en unidad de medida no es válido.']);
});

it('soft deletes products', function () {
    $product = Product::factory()->create();

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->delete(route('products.destroy', $product))
        ->assertRedirect(route('products.index'));

    expect($product->fresh()->trashed())->toBeTrue();
});
