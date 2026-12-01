@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
    <h1>Nuevo producto</h1>

    <form class="card" action="{{ route('productos.store') }}" method="POST">
        @include('productos._form')
    </form>
@endsection
