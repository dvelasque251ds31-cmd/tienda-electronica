<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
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
        return view('productos.create', [
            'product'    => new Product(),
            'categorias' => Category::where('is_active', true)->orderBy('name')->get(),
            'marcas'     => Brand::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());

        return redirect()->route('productos.index')
            ->with('ok', 'Producto registrado correctamente.');
    }

    public function show(Product $product)
    {
        $ultimasVentas = $product->saleDetails()
            ->with('sale')
            ->latest()
            ->take(10)
            ->get();

        return view('productos.show', [
            'product'       => $product->load(['category', 'brand']),
            'ultimasVentas' => $ultimasVentas,
        ]);
    }

    public function edit(Product $product)
    {
        return view('productos.edit', [
            'product'    => $product,
            'categorias' => Category::orderBy('name')->get(),
            'marcas'     => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('productos.show', $product)
            ->with('ok', 'Datos del producto actualizados.');
    }

    public function cambiarEstado(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        if ($product->is_active) {
            return back()->with('ok', 'Producto activado nuevamente para la venta.');
        }

        $aviso = 'Producto desactivado: ya no aparecerá disponible en el catálogo activo.';
        if ($product->stock > 0) {
            $aviso .= " Aún conserva {$product->stock} unidades en inventario.";
        }

        return back()->with('ok', $aviso);
    }
}