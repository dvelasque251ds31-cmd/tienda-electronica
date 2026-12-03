@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <hgroup>
        <h1>Catálogo de productos</h1>
        <p>{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}</p>
    </hgroup>

    <form method="GET" action="{{ route('productos.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Nombre, SKU o modelo">

            <select name="category_id">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected($categoryId == $categoria->id)>
                        {{ $categoria->name }}
                    </option>
                @endforeach
            </select>

            <select name="brand_id">
                <option value="">Todas las marcas</option>
                @foreach ($marcas as $marca)
                    <option value="{{ $marca->id }}" @selected($brandId == $marca->id)>
                        {{ $marca->name }}
                    </option>
                @endforeach
            </select>

            <select name="estado">
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos" @selected($estado === 'todos')>Todos</option>
            </select>

            <button type="submit">Filtrar</button>
        </div>
    </form>

    @if (auth()->user()->tieneRol('administrador'))
        <p>
            <a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a>
        </p>
    @endif

    @if ($productos->isEmpty())
        <p>No se encontraron productos con esos filtros.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Categoría / Marca</th>
                    <th>Precio venta</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td><code>{{ $producto->sku }}</code></td>
                        <td>
                            <strong>{{ $producto->name }}</strong>
                            @if ($producto->model)
                                <br><small>{{ $producto->model }}</small>
                            @endif
                        </td>
                        <td>{{ $producto->category->name }} · {{ $producto->brand->name }}</td>
                        <td>S/ {{ number_format($producto->sale_price, 2) }}</td>
                        <td>
                            {{ $producto->stock }}
                            @if ($producto->stock <= $producto->min_stock)
                                <small style="color: #f87171;">(Bajo)</small>
                            @endif
                        </td>
                        <td><x-estado :activo="$producto->is_active" /></td>
                        <td>
                            <a href="{{ route('productos.show', $producto) }}">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}
    @endif
@endsection