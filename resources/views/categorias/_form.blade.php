<label for="name">Nombre de la categoría *</label>
<input type="text" id="name" name="name"
       value="{{ old('name', $category->name) }}"
       placeholder="Ej. Audio y Sonido" required>
@error('name')
    <small class="error-campo">{{ $message }}</small>
@enderror

<label for="slug">Slug (opcional — se genera automático)</label>
<input type="text" id="slug" name="slug"
       value="{{ old('slug', $category->slug) }}"
       placeholder="ej-audio-y-sonido">
@error('slug')
    <small class="error-campo">{{ $message }}</small>
@enderror

<label for="description">Descripción (opcional)</label>
<textarea id="description" name="description" rows="3"
          placeholder="Breve detalle de los productos de esta línea">{{ old('description', $category->description) }}</textarea>
@error('description')
    <small class="error-campo">{{ $message }}</small>
@enderror

<label>
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1"
           @checked(old('is_active', $category->exists ? $category->is_active : true))>
    Categoría activa para ventas
</label>