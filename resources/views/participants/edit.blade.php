@extends('layouts.admin')

@section('title', 'Editar participante')

@section('content')
    <section class="panel narrow">
        <h1>Editar participante</h1>
        <form action="{{ route('participants.update', $participant) }}" method="POST">
            @csrf
            @method('PUT')
            @include('participants.fields')
            <div class="form-actions">
                <button class="button" type="submit">Actualizar participante</button>
                <a href="{{ route('participants.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
