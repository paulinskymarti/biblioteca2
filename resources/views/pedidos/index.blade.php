@extends('layouts.app')

@section('content')
 <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Listado pedidos</h1>
        <a href="{{ route('pedidos.create') }}" class="btn btn-primary">Nuevo Pedido</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Libro</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->id }}</td>
                <!-- Accedemos al nombre del alumno a través de la relación belongsTo -->
                <td>{{ $pedido->alumno->nombre }} {{ $pedido->alumno->apellido }}</td>
                <!-- Accedemos al título del libro -->
                <td>{{ $pedido->libro->titulo }}</td>
                <td>{{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</td>
                <td class="text-end">
                    
                        <a href="{{ route('pedidos.show', $pedido->id) }}" class="btn btn-sm btn-info text-white">Ver</a>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar pedido?')">Eliminar</button>
                        </form>
                   
                </td>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection