@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="heading">
        <h1>Productos</h1>
        <p>{{ $productos->total() }} en inventario</p>
    </div>

    @if ($productos->isEmpty())
        <p class="empty">No hay productos. <a href="{{ route('productos.create') }}">Crea el primero</a>.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>
                            <a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a>
                            @if ($producto->descripcion)
                                <span class="muted">{{ $producto->descripcion }}</span>
                            @endif
                        </td>
                        <td>${{ number_format($producto->precio, 2, ',', '.') }}</td>
                        <td>{{ $producto->stock }}</td>
                        <td class="actions">
                            <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($productos->hasPages())
            <nav class="pager">
                @if ($productos->onFirstPage())
                    <span>Anterior</span>
                @else
                    <a href="{{ $productos->previousPageUrl() }}">Anterior</a>
                @endif
                <span>Página {{ $productos->currentPage() }} de {{ $productos->lastPage() }}</span>
                @if ($productos->hasMorePages())
                    <a href="{{ $productos->nextPageUrl() }}">Siguiente</a>
                @else
                    <span>Siguiente</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
