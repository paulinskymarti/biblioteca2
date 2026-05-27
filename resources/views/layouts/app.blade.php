<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale())}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Biblioteca')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('libros.index') }}">{{__('app.library')}}</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('libros.*') ? 'active' : '' }}" href="{{ route('libros.index') }}">{{__('app.books')}}</a>
            <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">{{__('app.category')}}</a>
            <a class="nav-link {{ request()->routeIs('autores.*') ? 'active' : '' }}" href="{{ route('autores.index') }}">{{__('app.authors')}}</a>
            <a class="nav-link {{ request()->routeIs('alumnos.*') ? 'active' : '' }}" href="{{ route('alumnos.index') }}">{{__('app.alumns')}}</a>
            <a class="nav-link {{ request()->routeIs('carreras.*') ? 'active' : '' }}" href="{{ route('carreras.index') }}">{{__('app.careers')}}</a>
            <a class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}" href="{{ route('pedidos.index') }}">{{__('app.orders')}}</a>
        </div>
        <div class="ms-auto btn-group btn-group-sm" role="group" aria-label="Idioma">
            <a 
                href="{{ route('locale.switch','es') }}" 
                class="btn {{app()->getLocale() ==='es'? 'btn-light' : 'btn-outline-light' }}"
            >ES</a>
            <a 
                href="{{ route('locale.switch', 'en')}}"
                class="btn {{ app()->getLocale() === 'en' ? 'btn-light' : 'btn-outline-light' }}"
            >EN</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
