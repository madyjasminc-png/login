<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Productos')</title>
    <link rel="stylesheet" href="{{ asset('css/productos.css') }}">
</head>
<body>
    <header class="top">
        <a class="brand" href="{{ auth()->check() ? route('productos.index') : route('login') }}">Productos</a>
        @auth
            <nav>
                <a href="{{ route('productos.index') }}">Listado</a>
                <a class="button" href="{{ route('productos.create') }}">Nuevo producto</a>
                <span class="user">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="ghost">Salir</button>
                </form>
            </nav>
        @endauth
    </header>

    <main>
        @if (session('success'))
            <p class="flash">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
