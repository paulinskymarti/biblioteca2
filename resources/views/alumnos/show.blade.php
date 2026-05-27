@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">{{__('alumno.details')}}</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0">{{ $alumno->apellido }}, {{ $alumno->nombre }}</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                @if($alumno->nombre_archivo)
    <div class="row mb-4 text-center">
        <div class="col-md-6">
            <h6>Mostrando desde Storage:</h6>
            <img src="{{ asset('storage/' . $alumno->nombre_archivo) }}" alt="Foto Storage" class="img-thumbnail" style="max-height: 200px;">
        </div>
        <div class="col-md-6">
            <h6>Mostrando desde Base64:</h6>
            <img src="data:{{ $alumno->mime }};base64,{{ $alumno->base64 }}" alt="Foto Base64" class="img-thumbnail" style="max-height: 200px;">
        </div>
    </div>
@endif
                <dt class="col-sm-3">DNI:</dt>
                <dd class="col-sm-9">{{ $alumno->dni }}</dd>

                <dt class="col-sm-3">Dirección:</dt>
                <dd class="col-sm-9">{{ $alumno->direccion }}</dd>

                <dt class="col-sm-3">{{ __('alumno.career')}}</dt>
                {{-- Acá usamos la relación que configuraste en el Modelo --}}
                <dd class="col-sm-9">{{ $alumno->carrera->nombre }}</dd>
            </dl>

            <hr>

            <h5 class="mt-4">Historial de Pedidos de Libros</h5>
            {{-- Bonus: Si el alumno tiene la relación 'pedidos', mostramos su historial --}}
            @if($alumno->pedidos->count() > 0)
                <ul class="list-group mb-3">
                    @foreach($alumno->pedidos as $pedido)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Libro: {{ $pedido->libro->titulo ?? 'No disponible' }}
                            <span class="badge bg-secondary rounded-pill">
                                Fecha: {{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Este alumno aún no ha realizado pedidos.</p>
            @endif

        </div>
        <div class="card-footer">
            <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">{{ __('alumno.back') }}</a>
            <a href="{{ route('alumnos.edit', $alumno->id) }}" class="btn btn-warning">{{ __('alumno.edit') }}</a>
        </div>
    </div>
</div>
@endsection