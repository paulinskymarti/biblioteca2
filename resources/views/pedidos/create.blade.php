@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nuevo Pedido</h1>
<form action="{{ route('pedidos.store') }}" method="POST">
    @csrf
    @include('pedidos._form')
    <button type="submit" class="btn btn-success mt-3">Registrar Pedido</button>
</form>
</div>
@endsection