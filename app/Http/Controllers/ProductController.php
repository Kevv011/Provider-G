<?php

namespace App\Http\Controllers;

use App\Enums\UnitOfMeasure;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Lista el catálogo de productos.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();

        return Inertia::render('products/Index', [
            'products' => Product::query()
                ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Formulario de creación de producto.
     */
    public function create(): Response
    {
        return Inertia::render('products/Create', [
            'unitsOfMeasure' => UnitOfMeasure::options(),
        ]);
    }

    /**
     * Guarda un nuevo producto.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Producto creado.']);

        return to_route('products.index');
    }

    /**
     * Formulario de edición de producto.
     */
    public function edit(Product $product): Response
    {
        return Inertia::render('products/Edit', [
            'product' => $product,
            'unitsOfMeasure' => UnitOfMeasure::options(),
        ]);
    }

    /**
     * Actualiza el producto.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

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
