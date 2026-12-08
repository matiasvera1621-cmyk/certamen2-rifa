@extends('layouts.admin')

@section('title', 'Registrar participante')

@section('content')
    <section class="panel narrow">
        <h1>Registrar participante</h1>
        <p>Al guardar, el número queda reservado para este participante.</p>
        <form action="{{ route('participants.store') }}" method="POST">
            @csrf
            @include('participants.fields')
            <div class="form-actions">
                <button class="button" type="submit">Guardar participante</button>
                <a href="{{ route('participants.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
