@extends('layouts.app')

@section('content')

   <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">   Carreras</h1>
        <a href="{{ route('carreras.create') }}" class="btn btn-primary">Nueva carrera</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th width="200px">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carreras as $carrera)
            <tr>
                <td>{{ $carrera->id }}</td>
                <td><strong>{{ $carrera->nombre }}</strong></td>
                <td>{{ Str::limit($carrera->descripcion, 50) }}</td>
                <td class="text-end">
                        <a href="{{ route('carreras.show', $carrera->id) }}" class="btn btn-sm btn-info text-white">Ver</a>
                        <a href="{{ route('carreras.edit', $carrera->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('carreras.destroy', $carrera->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar carrera?')">Borrar</button>
                        </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection