@extends('layouts.app')

@section('title', 'Libros')

@section('content')
<div class="contein">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{__('libro.book')}}
        </h1>
        <a href="{{ route('libros.create') }}" class="btn btn-primary">Nuevo libro</a>
    </div>
</div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>{{__('libro.title')}}</th>
                    <th>{{__('libro.category')}}</th>
                    <th>{{__('libro.authors')}}</th>
                    <th class="text-end">{{__('libro.actions')}}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($libros as $libro)
                    <tr>
                        <td>{{ $libro->id }}</td>
                        <td>{{ $libro->titulo }}</td>
                        <td>{{ $libro->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td>{{ $libro->autores->pluck('nombre')->join(', ') }}</td>
                        <td class="text-end">
                            <a href="{{ route('libros.show', $libro) }}" class="btn btn-sm btn-info">{{__('libro.view')}}</a>
                            <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-warning">{{__('libro.edit')}}</a>
                            <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">{{__('libro.delete')}}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-3">No hay libros registrados.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $libros->links() }}
    </div>
@endsection
