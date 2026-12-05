<?php

namespace App\Http\Controllers;

use App\Enums\ImageFormat;
use App\Enums\MediaCollectionName;
use App\Enums\PermissionName;
use App\Enums\RecordStatus;
use App\Enums\UnitOfMeasure;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewProducts->value, only: ['index']),
            new Middleware('can:'.PermissionName::ManageProducts->value, except: ['index']),
        ];
    }

    /**
     * Lista el catálogo de productos.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $unitOfMeasure = $request->enum('unit_of_measure', UnitOfMeasure::class);
        $status = $request->enum('status', RecordStatus::class);

        return Inertia::render('products/Index', [
            'products' => ProductResource::collection(
                Product::query()
                    ->with('media')
                    ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
                    ->when($unitOfMeasure, fn ($query) => $query->where('unit_of_measure', $unitOfMeasure))
                    ->when($status, fn ($query) => $query->where('is_active', $status->isActive()))
                    ->orderBy('name')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'filters' => [
                'search' => $search,
                'unit_of_measure' => $unitOfMeasure?->value,
                'status' => $status?->value,
            ],
            'unitsOfMeasure' => UnitOfMeasure::options(),
            'statuses' => RecordStatus::options(),
        ]);
    }

    /**
     * Formulario de creación de producto.
     */
    public function create(): Response
    {
        return Inertia::render('products/Create', [
            'unitsOfMeasure' => UnitOfMeasure::options(),
            'imageAccept' => ImageFormat::acceptAttribute(),
        ]);
    }

    /**
     * Guarda un nuevo producto.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->safe()->except(['image', 'remove_image']));

        if ($request->hasFile('image')) {
            $product->addMediaFromRequest('image')->toMediaCollection(MediaCollectionName::ProductImage->value);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto creado.']);

        return to_route('products.index');
    }

    /**
     * Formulario de edición de producto.
     */
    public function edit(Product $product): Response
    {
        $product->load('media');

        return Inertia::render('products/Edit', [
            'product' => ProductResource::make($product),
            'unitsOfMeasure' => UnitOfMeasure::options(),
            'imageAccept' => ImageFormat::acceptAttribute(),
        ]);
    }

    /**
     * Actualiza el producto.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->safe()->except(['image', 'remove_image']));

        if ($request->hasFile('image')) {
            // La colección es singleFile: reemplaza la imagen anterior.
            $product->addMediaFromRequest('image')->toMediaCollection(MediaCollectionName::ProductImage->value);
        } elseif ($request->boolean('remove_image')) {
            $product->clearMediaCollection(MediaCollectionName::ProductImage->value);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto actualizado.']);

        return to_route('products.index');
    }

    /**
     * Elimina el producto (soft delete).
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto eliminado.']);

        return to_route('products.index');
    }
}
