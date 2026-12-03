<div class="grid">
    <div>
        <label for="sku">Código SKU *</label>
        <input type="text" id="sku" name="sku"
               value="{{ old('sku', $product->sku) }}"
               placeholder="Ej. CEL-SAM-A55" required>
        @error('sku')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="name">Nombre del producto *</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $product->name) }}"
               placeholder="Ej. Galaxy A55 5G 256GB" required>
        @error('name')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="category_id">Categoría *</label>
        <select id="category_id" name="category_id" required>
            <option value="">— Seleccionar —</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                        @selected(old('category_id', $product->category_id) == $categoria->id)>
                    {{ $categoria->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="brand_id">Marca *</label>
        <select id="brand_id" name="brand_id" required>
            <option value="">— Seleccionar —</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id }}"
                        @selected(old('brand_id', $product->brand_id) == $marca->id)>
                    {{ $marca->name }}
                </option>
            @endforeach
        </select>
        @error('brand_id')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="model">Modelo (opcional)</label>
        <input type="text" id="model" name="model"
               value="{{ old('model', $product->model) }}"
               placeholder="Ej. SM-A556E">
        @error('model')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="warranty_months">Garantía *</label>
        <select id="warranty_months" name="warranty_months" required>
            @foreach (\App\Models\Product::GARANTIAS as $meses => $etiqueta)
                <option value="{{ $meses }}"
                        @selected((string) old('warranty_months', $product->exists ? $product->warranty_months : 12) === (string) $meses)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('warranty_months')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="purchase_price">Precio de compra (S/) *</label>
        <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price"
               value="{{ old('purchase_price', $product->purchase_price) }}" required>
        @error('purchase_price')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="sale_price">Precio de venta (S/) *</label>
        <input type="number" step="0.01" min="0" id="sale_price" name="sale_price"
               value="{{ old('sale_price', $product->sale_price) }}" required>
        @error('sale_price')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="stock">Stock inicial *</label>
        <input type="number" min="0" id="stock" name="stock"
               value="{{ old('stock', $product->exists ? $product->stock : 0) }}" required>
        @error('stock')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="min_stock">Stock mínimo de alerta *</label>
        <input type="number" min="0" id="min_stock" name="min_stock"
               value="{{ old('min_stock', $product->exists ? $product->min_stock : 5) }}" required>
        @error('min_stock')
            <small class="error-campo">{{ $message }}</small>
        @enderror
    </div>
</div>

<label for="description">Descripción técnica (opcional)</label>
<textarea id="description" name="description" rows="3"
          placeholder="Especificaciones principales del producto">{{ old('description', $product->description) }}</textarea>
@error('description')
    <small class="error-campo">{{ $message }}</small>
@enderror