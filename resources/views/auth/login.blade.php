@extends('layouts.admin')

@section('title', 'Iniciar sesión')

@section('content')
    <section class="panel narrow auth-panel">
        <h1>Sistema de rifa</h1>
        <p>Ingresa con tu cuenta de administración.</p>
        @if ($errors->any())
            <p role="alert" class="error">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('login.authenticate') }}">
            @csrf
            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="button" type="submit">Iniciar sesión</button>
        </form>
    </section>
@endsection
