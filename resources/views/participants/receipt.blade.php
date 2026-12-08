@extends('layouts.admin')

@section('title', 'Comprobante de reserva')

@section('content')
    <article class="panel narrow receipt">
        <h1>Comprobante de reserva</h1>
        <dl>
            <dt>Folio</dt>
            <dd>{{ $participant->id }}</dd>
            <dt>Participante</dt>
            <dd>{{ $participant->nombre }} {{ $participant->apellido }}</dd>
            <dt>Número de rifa</dt>
            <dd><strong>{{ $participant->numero_rifa }}</strong></dd>
        </dl>
        <div class="form-actions">
            <button type="button" class="button" onclick="window.print()">Imprimir comprobante</button>
            <a href="{{ route('participants.index') }}">Volver al listado</a>
        </div>
    </article>
@endsection
