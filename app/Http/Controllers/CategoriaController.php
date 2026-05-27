<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::query()
            ->withCount('libros')
            ->latest()
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:categorias,nombre'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Categoria::create($data);

        return redirect()
            ->route('categorias.index')
            ->with('success', __('categoria.created'));
    }

    public function show(Categoria $categoria)
    {
        $categoria->load('libros.autores');

        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        $categoria->update($data);

        return redirect()
            ->route('categorias.index')
            ->with('success', __('categoria.updated'));
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->libros()->exists()) {
            return redirect()
                ->route('categorias.index')
                ->with('error', __('categoria.error'));
        }

        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('success', __('categoria.deleted'));
    }
}
