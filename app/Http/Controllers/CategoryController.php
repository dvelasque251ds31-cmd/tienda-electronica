<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $categorias = Category::query()
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('name', 'ilike', "%$buscar%")
                      ->orWhere('slug', 'ilike', "%$buscar%")
                      ->orWhere('description', 'ilike', "%$buscar%");
                });
            })
            ->withCount('products')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'buscar'));
    }

    public function create()
    {
        return view('categorias.create', [
            'category' => new Category(),
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría registrada correctamente.');
    }

    public function show(Category $category)
    {
        $productos = $category->products()
            ->with('brand')
            ->orderBy('name')
            ->take(10)
            ->get();

        return view('categorias.show', [
            'category'  => $category->loadCount('products'),
            'productos' => $productos,
        ]);
    }

    public function edit(Category $category)
    {
        return view('categorias.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categorias.show', $category)
            ->with('ok', 'Categoría actualizada correctamente.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('ok', 'No se puede eliminar: esta categoría tiene productos asociados.');
        }

        $category->delete();

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría eliminada correctamente.');
    }
}