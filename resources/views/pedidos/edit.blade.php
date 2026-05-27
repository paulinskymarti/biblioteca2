@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Pedido</h1>
<form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
    @csrf
    @method('PUT')
    @include('pedidos._form')
    <button type="submit" class="btn btn-success mt-3">Actualizar Pedido</button>
</form>
</div>
@endsection