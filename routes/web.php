<?php

use App\Http\Controllers\AutorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\PedidoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('libros.index');
});

Route::get('/locale/{locale}', function (Request $request, string $locale) {
    abort_unless(in_array($locale,['es','en'], true),404);

    App::setLocale($locale);

    return back()->withCookie(cookie()->forever('locale', $locale));
})->name('locale.switch');

Route::resource('categorias', CategoriaController::class);
Route::resource('autores', AutorController::class)->parameters(['autores' => 'autor']);
Route::resource('libros', LibroController::class);
Route::resource('carreras', CarreraController::class);
Route::resource('alumnos', AlumnoController::class);
Route::resource('pedidos', PedidoController::class);