@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Crear Carrera</h1>
    <form action="{{ route('carreras.store') }}" method="POST">
        @csrf
        @include('carreras._form')
        <button type="submit" class="btn btn-success mt-3">Guardar</button>
    </form>
</div>
@endsection