@extends('layouts.app')

@section('title', 'Nueva categoria')

@section('content')
    <h1 class="h3 mb-3">Nueva categoria</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categorias.store') }}" method="POST">
                @include('categorias._form', ['buttonText' => 'Crear categoria'])
            </form>
        </div>
    </div>
@endsection
