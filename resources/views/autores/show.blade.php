@extends('layouts.app')

@section('title', 'Detalle de autor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $autor->nombre }}</h1>
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-0"><strong>Biografía:</strong> {{ $autor->biografia ?: 'Sin biografía' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Libros del autor</div>
        <ul class="list-group list-group-flush">
            @forelse($autor->libros as $libro)
                <li class="list-group-item">
                    <a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a>
                    <span class="text-muted">({{ $libro->categoria->nombre ?? 'Sin categoría' }})</span>
                </li>
            @empty
                <li class="list-group-item text-muted">No hay libros asociados.</li>
            @endforelse
        </ul>
    </div>
@endsection
