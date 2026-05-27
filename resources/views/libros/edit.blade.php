@extends('layouts.app')

@section('title', 'Editar libro')

@section('content')
    <h1 class="h3 mb-3">Editar libro</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('libros.update', $libro) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @include('libros._form', ['buttonText' => 'Actualizar libro'])
            </form>
        </div>
    </div>
@endsection
