@extends('layouts.app')

@section('content')
     <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ __('alumno.list') }}</h1>
        <a href="{{ route('alumnos.create') }}" class="btn btn-primary">{{ __('alumno.create') }}</a>
    </div>
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif


    <table class="table table-striped">
        <thead>
            <tr>
                <th>DNI</th>
                <th>{{ __('alumno.full') }}</th>
                <th>{{ __('alumno.career') }}</th>
                <th>{{ __('alumno.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alumnos as $alumno)
            <tr>
                <td>{{ $alumno->dni }}</td>
                <td>{{ $alumno->apellido }}, {{ $alumno->nombre }}</td>
                <!-- Gracias a la relación belongsTo que hicimos en el punto 2 -->
                <td>{{ $alumno->carrera->nombre }}</td> 
                <td class="text-end">
                    <a href="{{ route('alumnos.show', $alumno->id) }}" class="btn btn-info btn-sm">{{ __('alumno.view') }}</a>
                    <a href="{{ route('alumnos.edit', $alumno->id) }}" class="btn btn-warning btn-sm">{{ __('alumno.edit') }}</a>
                     <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">{{ __('alumno.delete') }}</button>
                            </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection