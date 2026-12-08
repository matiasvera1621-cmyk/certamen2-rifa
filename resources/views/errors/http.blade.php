<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error {{ $status }} · Sistema de rifa</title>
    <link rel="stylesheet" href="{{ asset('rifa.css') }}">
</head>
<body>
    <main class="shell">
        <h1>Error {{ $status }}</h1>
        <p>{{ $message }}</p>
        <a href="{{ url('/') }}">Volver al inicio</a>
    </main>
</body>
</html>
