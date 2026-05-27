@extends('layouts.app')

@section('title', 'Detalle de libro')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $libro->titulo }}</h1>
        <a href="{{ route('libros.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($libro->nombre_archivo)
    <div class="row mb-4 text-center">
        <div class="col-md-6">
            <h6>Mostrando desde Storage:</h6>
            <img src="{{ asset('storage/' . $libro->nombre_archivo) }}" alt="Portada Storage" class="img-thumbnail" style="max-height: 250px;">
        </div>
        <div class="col-md-6">
            <h6>Mostrando desde Base64:</h6>
            <img src="data:{{ $libro->mime }};base64,{{ $libro->base64 }}" alt="Portada Base64" class="img-thumbnail" style="max-height: 250px;">
        </div>
    </div>
@endif
            <p><strong>Categoría:</strong> {{ $libro->categoria->nombre ?? 'Sin categoría' }}</p>
            <p><strong>Autores:</strong> {{ $libro->autores->pluck('nombre')->join(', ') }}</p>
            <p><strong>ISBN:</strong> {{ $libro->isbn ?: 'No informado' }}</p>
            <p><strong>Año de publicación:</strong> {{ $libro->anio_publicacion ?: 'No informado' }}</p>
            <p class="mb-0"><strong>Resumen:</strong> {{ $libro->resumen ?: 'Sin resumen' }}</p>
        </div>
    </div>
@endsection
