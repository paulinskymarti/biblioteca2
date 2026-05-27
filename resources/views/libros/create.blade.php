@extends('layouts.app')

@section('title', 'Nuevo libro')

@section('content')
    <h1 class="h3 mb-3">{{__('libro.create')}}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('libros.store') }}" method="POST" enctype="multipart/form-data">
                @include('libros._form', ['buttonText' => '{{__('libro.create')}}'])
            </form>
        </div>
    </div>
@endsection
