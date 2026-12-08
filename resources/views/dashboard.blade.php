@extends('layouts.admin')

@section('title', 'Panel de administración')

@section('content')
    <h1>Panel de administración</h1>
    <div class="metrics">
        <section class="metric">
            <h2>Números reservados</h2>
            <p>{{ $reservedCount }}</p>
            <a class="button" href="{{ route('participants.create') }}">Reservar número</a>
        </section>
        <section class="metric">
            <h2>Premios registrados</h2>
            <p>{{ $prizeCount }}</p>
            <a class="button" href="{{ route('prizes.index') }}">Gestionar premios</a>
        </section>
    </div>
@endsection
