<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::query()
            ->withCount('libros')
            ->latest()
            ->paginate(10);

        return view('autores.index', compact('autores'));
    }

    public function create()
    {
        return view('autores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'biografia' => ['nullable', 'string'],
        ]);

        Autor::create($data);

        return redirect()
            ->route('autores.index')
            ->with('success', __('Autor.created'));
    }

    public function show(Autor $autor)
    {
        $autor->load('libros.categoria');

        return view('autores.show', compact('autor'));
    }

    public function edit(Autor $autor)
    {
        return view('autores.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'biografia' => ['nullable', 'string'],
        ]);

        $autor->update($data);

        return redirect()
            ->route('autores.index')
            ->with('success', __('Autor.updated'));
    }

    public function destroy(Autor $autor)
    {
        if ($autor->libros()->exists()) {
            return redirect()
                ->route('autores.index')
                ->with('error', __('Autor.error'));
        }

        $autor->delete();

        return redirect()
            ->route('autores.index')
            ->with('success',__('Autor.deleted'));
    }
}
