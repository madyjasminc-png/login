@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <h1>Iniciar sesión</h1>

    <form class="card narrow" action="{{ route('login') }}" method="POST">
        @csrf

        <label>
            Correo
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </label>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Contraseña
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <label class="check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Recordarme
        </label>

        <button type="submit">Entrar</button>
    </form>
@endsection
