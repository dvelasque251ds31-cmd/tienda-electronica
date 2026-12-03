<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $marcas = Brand::query()
            ->withCount('products')
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('name', 'ilike', "%$buscar%")
                      ->orWhere('slug', 'ilike', "%$buscar%")
                      ->orWhere('country', 'ilike', "%$buscar%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('marcas.index', compact('marcas', 'buscar'));
    }

    public function create()
    {
        return view('marcas.create', ['brand' => new Brand(['is_active' => true])]);
    }

    public function store(StoreBrandRequest $request)
    {
        Brand::create($request->validated());

        return redirect()->route('marcas.index')
            ->with('ok', 'Marca registrada correctamente.');
    }

    public function show(Brand $brand)
    {
        $brand->loadCount('products');
        $productos = $brand->products()->with('category')->orderBy('name')->get();

        return view('marcas.show', compact('brand', 'productos'));
    }

    public function edit(Brand $brand)
    {
        return view('marcas.edit', compact('brand'));
    }

    public function update(UpdateBrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());

        return redirect()->route('marcas.show', $brand)
            ->with('ok', 'Marca actualizada correctamente.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'No se puede eliminar: esta marca tiene productos asociados.');
        }

        $brand->delete();

        return redirect()->route('marcas.index')
            ->with('ok', 'Marca eliminada correctamente.');
    }
}