@extends('layouts.app')

@section('title', 'Editar autor')

@section('content')
    <h1 class="h3 mb-3">Editar autor</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('autores.update', $autor) }}" method="POST">
                @method('PUT')
                @include('autores._form', ['buttonText' => 'Actualizar autor'])
            </form>
        </div>
    </div>
@endsection
