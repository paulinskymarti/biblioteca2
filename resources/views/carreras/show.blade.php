@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ficha de Carrera</h1>

    <div class="card border-primary mb-4">
        <div class="card-body">
            <h3 class="card-title text-primary">{{ $carrera->nombre }}</h3>
            <p class="card-text">{{ $carrera->descripcion }}</p>
        </div>
    </div>

    <h4 class="mt-4">Alumnos Inscritos</h4>
    <div class="list-group shadow-sm">
        {{-- Accedemos a los alumnos de esta carrera mediante la relación --}}
        @forelse($carrera->alumnos as $alumno)
            <a href="{{ route('alumnos.show', $alumno->id) }}" class="list-group-item list-group-item-action">
                {{ $alumno->dni }} - {{ $alumno->apellido }}, {{ $alumno->nombre }}
            </a>
        @empty
            <p class="text-muted">No hay alumnos registrados en esta carrera actualmente.</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('carreras.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@endsection