@extends('layouts.app')

@section('title', 'Editar categoria')

@section('content')
    <h1 class="h3 mb-3">Editar categoria</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categorias.update', $categoria) }}" method="POST">
                @method('PUT')
                @include('categorias._form', ['buttonText' => 'Actualizar categoria'])
            </form>
        </div>
    </div>
@endsection
