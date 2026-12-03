<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $buscar     = trim($request->input('buscar', ''));
        $categoryId = $request->input('category_id');
        $brandId    = $request->input('brand_id');
        $estado     = $request->input('estado', 'activos');

        $productos = Product::query()
            ->with(['category', 'brand'])
            ->deCategoria($categoryId)
            ->deMarca($brandId)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('is_active', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('name', 'ilike', "%$buscar%")
                      ->orWhere('sku', 'ilike', "%$buscar%")
                      ->orWhere('model', 'ilike', "%$buscar%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categorias = Category::orderBy('name')->get();
        $marcas     = Brand::orderBy('name')->get();

        return view('productos.index', compact(
            'productos', 'categorias', 'marcas',
            'buscar', 'categoryId', 'brandId', 'estado'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        //
    }

    public function update(Request $request, Product $product)
    {
        //
    }

    public function cambiarEstado(Product $product)
    {
        //
    }
}