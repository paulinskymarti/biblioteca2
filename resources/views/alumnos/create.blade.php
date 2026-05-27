@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nuevo Alumno</h1>

    <form action="{{ route('alumnos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf 

        {{-- ACÁ VA EL INCLUDE: Trae todos los inputs del archivo _form --}}
        @include('alumnos._form')

        <div class="mt-3">
            <button type="submit" class="btn btn-success">{{ __('alumno.create') }}</button>
            <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">{{ __('alumno.back') }}</a>
        </div>
    </form>
</div>
@endsection