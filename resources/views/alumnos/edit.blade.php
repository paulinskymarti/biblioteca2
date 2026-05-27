@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ __('alumno.edit') }}</h1>

   <form action="{{ route('alumnos.update', $alumno->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Esto le avisa a Laravel que es una actualización --}}

        {{-- ACÁ VA EL MISMO INCLUDE: Reutilizamos los mismos campos --}}
        @include('alumnos._form')

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ __('alumno.data') }}</button>
            <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">{{ __('alumno.cancel') }}</a>
        </div>
    </form>
</div>
@endsection