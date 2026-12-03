<label>Nombre de la marca
    <input type="text" name="name" value="{{ old('name', $brand->name) }}"
           @error('name') aria-invalid="true" @enderror>
    @error('name') <small class="error-campo">{{ $message }}</small> @enderror
</label>

<label>País de origen
    <input type="text" name="country" value="{{ old('country', $brand->country) }}"
           placeholder="Ej. Japón, Corea del Sur, EE. UU."
           @error('country') aria-invalid="true" @enderror>
    @error('country') <small class="error-campo">{{ $message }}</small> @enderror
</label>

<label>
    <input type="checkbox" name="is_active" value="1"
           @checked(old('is_active', $brand->is_active))>
    Marca activa (disponible para registrar productos)
</label>