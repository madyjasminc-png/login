@csrf
@if ($producto->exists)
    @method('PUT')
@endif

<label>
    Nombre
    <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required maxlength="255">
</label>
@error('nombre')
    <p class="error">{{ $message }}</p>
@enderror

<label>
    Descripción
    <textarea name="descripcion" rows="4">{{ old('descripcion', $producto->descripcion) }}</textarea>
</label>
@error('descripcion')
    <p class="error">{{ $message }}</p>
@enderror

<div class="row">
    <div>
        <label>
            Precio
            <input type="number" name="precio" value="{{ old('precio', $producto->precio) }}" required min="0" step="0.01">
        </label>
        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>
            Stock
            <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" required min="0" step="1">
        </label>
        @error('stock')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="actions">
    <button type="submit">{{ $producto->exists ? 'Actualizar' : 'Guardar' }}</button>
    <a class="button ghost" href="{{ route('productos.index') }}">Cancelar</a>
</div>
