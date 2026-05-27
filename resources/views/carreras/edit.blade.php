@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Carrera</h1>
    <form action="{{ route('carreras.update', $carrera->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('carreras._form')
        <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
    </form>
</div>
@endsection