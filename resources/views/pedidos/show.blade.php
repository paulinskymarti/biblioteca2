@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle del Pedido #{{ $pedido->id }}</h1>

    <div class="card shadow">
        <div class="card-header bg-info text-white">
            Información del Préstamo
        </div>
        <div class="card-body">
            <h5 class="card-title">Libro: <strong>{{ $pedido->libro->titulo }}</strong></h5>
            <hr>
            <p><strong>Alumno:</strong> {{ $pedido->alumno->nombre }} {{ $pedido->alumno->apellido }}</p>
            <p><strong>DNI Alumno:</strong> {{ $pedido->alumno->dni }}</p>
            <p><strong>Fecha de Pedido:</strong> {{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</p>
        </div>
        <div class="card-footer text-muted d-flex justify-content-between">
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver al listado</a>
            <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning">Editar Pedido</a>
        </div>
    </div>
</div>
@endsection