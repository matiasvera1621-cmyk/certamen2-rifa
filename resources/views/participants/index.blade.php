@extends('layouts.admin')

@section('title', 'Participantes')

@section('content')
    <section class="panel">
        <div class="page-heading">
            <h1>Participantes</h1>
            <a class="button" href="{{ route('participants.create') }}">Registrar participante</a>
        </div>
        <form class="search" method="GET" action="{{ route('participants.index') }}">
            <div class="field">
                <label for="q">Nombre, apellido o número</label>
                <input type="search" id="q" name="q" value="{{ $search }}" maxlength="100">
            </div>
            <button class="button" type="submit">Buscar</button>
            @if ($search !== '')
                <a href="{{ route('participants.index') }}">Limpiar búsqueda</a>
            @endif
        </form>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th scope="col">N.º de rifa</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $participant)
                        <tr>
                            <td>{{ $participant->numero_rifa }}</td>
                            <td>{{ $participant->nombre }}</td>
                            <td>{{ $participant->apellido }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('participants.receipt', $participant) }}">Comprobante</a>
                                    <a href="{{ route('participants.edit', $participant) }}">Editar</a>
                                    <form action="{{ route('participants.destroy', $participant) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar este participante y liberar su número?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">{{ $search === '' ? 'Todavía no hay participantes registrados.' : 'No se encontraron participantes.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($participants->hasPages())
            <nav aria-label="Páginas de participantes" class="pagination">
                @if ($participants->previousPageUrl())
                    <a class="button secondary" href="{{ $participants->previousPageUrl() }}">Anterior</a>
                @endif
                @if ($participants->nextPageUrl())
                    <a class="button secondary" href="{{ $participants->nextPageUrl() }}">Siguiente</a>
                @endif
            </nav>
        @endif
    </section>
@endsection
