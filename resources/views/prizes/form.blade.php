@extends('layouts.admin')

@php
    $title = $prize->exists ? 'Editar premio' : 'Registrar premio';
@endphp

@section('title', $title)

@section('content')
    <header class="page-heading">
        <h1>{{ $title }}</h1>
    </header>

    <form method="POST" class="card" action="{{ $prize->exists ? route('prizes.update', $prize) : route('prizes.store') }}">
        @csrf
        @if ($prize->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" value="{{ old('nombre', $prize->nombre) }}" maxlength="255" required @error('nombre') aria-invalid="true" aria-describedby="nombre-error" @enderror>
            @error('nombre')
                <p class="error" id="nombre-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="descripcion">Descripción (opcional)</label>
            <textarea id="descripcion" name="descripcion" rows="5" maxlength="2000" @error('descripcion') aria-invalid="true" aria-describedby="descripcion-error" @enderror>{{ old('descripcion', $prize->descripcion) }}</textarea>
            @error('descripcion')
                <p class="error" id="descripcion-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button class="button" type="submit">Guardar premio</button>
            <a class="button secondary" href="{{ route('prizes.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
