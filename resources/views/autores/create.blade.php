@extends('layouts.app')

@section('title', 'Nuevo autor')

@section('content')
    <h1 class="h3 mb-3">Nuevo autor</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('autores.store') }}" method="POST">
                @include('autores._form', ['buttonText' => 'Crear autor'])
            </form>
        </div>
    </div>
@endsection
