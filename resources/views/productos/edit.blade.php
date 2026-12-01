@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
    <h1>Editar producto</h1>

    <form class="card" action="{{ route('productos.update', $producto) }}" method="POST">
        @include('productos._form')
    </form>
@endsection
