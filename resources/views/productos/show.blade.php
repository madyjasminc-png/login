@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
    <h1>{{ $producto->nombre }}</h1>

    <dl class="card">
        <div>
            <dt>Descripción</dt>
            <dd>{{ $producto->descripcion ?: 'Sin descripción' }}</dd>
        </div>
        <div>
            <dt>Precio</dt>
            <dd>${{ number_format($producto->precio, 2, ',', '.') }}</dd>
        </div>
        <div>
            <dt>Stock</dt>
            <dd>{{ $producto->stock }}</dd>
        </div>
    </dl>

    <div class="actions">
        <a class="button" href="{{ route('productos.edit', $producto) }}">Editar</a>
        <a class="button ghost" href="{{ route('productos.index') }}">Volver</a>
        <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Eliminar</button>
        </form>
    </div>
@endsection
