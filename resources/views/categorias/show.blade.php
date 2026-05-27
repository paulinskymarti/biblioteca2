@extends('layouts.app')

@section('title', 'Detalle de categoria')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $categoria->nombre }}</h1>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-0"><strong>Descripción:</strong> {{ $categoria->descripcion ?: 'Sin descripción' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Libros de esta categoría</div>
        <ul class="list-group list-group-flush">
            @forelse($categoria->libros as $libro)
                <li class="list-group-item">
                    <a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a>
                </li>
            @empty
                <li class="list-group-item text-muted">No hay libros asociados.</li>
            @endforelse
        </ul>
    </div>
@endsection
