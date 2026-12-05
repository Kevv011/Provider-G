<?php

use App\Enums\ImageFormat;
use App\Enums\MediaCollectionName;
use App\Enums\RoleName;
use App\Enums\UnitOfMeasure;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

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

it('filters products by status and unit of measure', function () {
    Product::factory()->create(['name' => 'RESMA CARTA', 'unit_of_measure' => UnitOfMeasure::Ream]);
    Product::factory()->inactive()->create(['unit_of_measure' => UnitOfMeasure::Ream]);
    Product::factory()->create(['unit_of_measure' => UnitOfMeasure::Box]);

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->get(route('products.index', ['status' => 'active', 'unit_of_measure' => UnitOfMeasure::Ream->value]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.name', 'RESMA CARTA'));
});

it('stores a PNG image and generates its thumbnail', function () {
    Storage::fake('public');

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('products.store'), [
            'name' => 'CLIP #1 CAJA',
            'unit_of_measure' => UnitOfMeasure::Box->value,
            'is_active' => true,
            'image' => UploadedFile::fake()->image('clip.png', 400, 400),
        ])
        ->assertRedirect(route('products.index'));

    $media = Product::sole()->getFirstMedia(MediaCollectionName::ProductImage->value);

    expect($media)->not->toBeNull()
        ->and($media->hasGeneratedConversion('thumb'))->toBeTrue();
});

it('only accepts image formats the server can process', function () {
    $unsupported = array_filter(ImageFormat::cases(), fn (ImageFormat $format): bool => ! $format->isSupported());

    if ($unsupported === []) {
        $this->markTestSkipped('El servidor procesa todos los formatos.');
    }

    $format = array_values($unsupported)[0];

    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->post(route('products.store'), [
            'name' => 'CLIP #1 CAJA',
            'unit_of_measure' => UnitOfMeasure::Box->value,
            'is_active' => true,
            'image' => UploadedFile::fake()->create("clip.{$format->extensions()[0]}", 10, $format->mimeType()),
        ])
        ->assertSessionHasErrors('image');
});
