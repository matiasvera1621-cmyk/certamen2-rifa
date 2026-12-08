<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistema de rifa') · Sistema de rifa</title>
    <link rel="stylesheet" href="{{ asset('rifa.css') }}">
</head>
<body>
    @auth
        <header class="topbar">
            <div class="shell">
                <a class="brand" href="{{ route('dashboard') }}">Sistema de rifa</a>
                <nav aria-label="Administración">
                    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Panel</a>
                    <a href="{{ route('participants.index') }}" @if(request()->routeIs('participants.*')) aria-current="page" @endif>Participantes</a>
                    <a href="{{ route('prizes.index') }}" @if(request()->routeIs('prizes.*')) aria-current="page" @endif>Premios</a>
                </nav>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button secondary" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </header>
    @endauth
    <main class="shell">
        @if(session('success'))
            <p class="success" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
