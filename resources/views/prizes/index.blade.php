@extends('layouts.admin')

@section('title', 'Premios')

@section('content')
    <header class="page-heading">
        <h1>Premios</h1>
        <a class="button" href="{{ route('prizes.create') }}">Registrar premio</a>
    </header>

    @if ($prizes->total())
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($prizes as $prize)
                        <tr>
                            <th scope="row">{{ $prize->nombre }}</th>
                            <td>{{ $prize->descripcion ?? '—' }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="button secondary" href="{{ route('prizes.edit', $prize) }}">Editar</a>
                                    <form method="POST" action="{{ route('prizes.destroy', $prize) }}" onsubmit="return confirm('¿Eliminar este premio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($prizes->hasPages())
            <nav class="pagination" aria-label="Páginas de premios">
                @if ($prizes->previousPageUrl())
                    <a class="button secondary" href="{{ $prizes->previousPageUrl() }}" rel="prev">Anterior</a>
                @endif
                <span>Página {{ $prizes->currentPage() }} de {{ $prizes->lastPage() }}</span>
                @if ($prizes->nextPageUrl())
                    <a class="button secondary" href="{{ $prizes->nextPageUrl() }}" rel="next">Siguiente</a>
                @endif
            </nav>
        @endif
    @else
        <p>Aún no hay premios registrados.</p>
    @endif
@endsection
