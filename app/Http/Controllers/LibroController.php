<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::query()
            ->with(['categoria', 'autores'])
            ->latest()
            ->paginate(10);

        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        $categorias = Categoria::query()->orderBy('nombre')->get();
        $autores = Autor::query()->orderBy('nombre')->get();

        return view('libros.create', compact('categorias', 'autores'));
    }

   public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:100', 'unique:libros,isbn'],
            'anio_publicacion' => ['nullable', 'integer', 'min:0', 'max:' . now()->year],
            'resumen' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'autores' => ['required', 'array', 'min:1'],
            'autores.*' => ['required', 'distinct', 'exists:autores,id'],
            'portada' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'] 
        ]);

        // 1. Preparamos los datos básicos del libro en un arreglo
        $datosLibro = [
            'titulo' => $data['titulo'],
            'isbn' => $data['isbn'] ?? null,
            'anio_publicacion' => $data['anio_publicacion'] ?? null,
            'resumen' => $data['resumen'] ?? null,
            'categoria_id' => $data['categoria_id'],
        ];

        // 2. Procesamos la portada SI es que el usuario subió una
        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            
            // Guardamos en Storage (carpeta portadas)
            $path = $file->store('portadas', 'public');
            
            // Convertimos a Base64
            $contenido = file_get_contents($file);
            $base64 = base64_encode($contenido);
            $mime = $file->getMimeType();

            // Sumamos los datos de la imagen al arreglo del libro
            $datosLibro['nombre_archivo'] = $path;
            $datosLibro['base64'] = $base64;
            $datosLibro['mime'] = $mime;
        }

        // 3. Creamos el libro con todos los datos juntos (básicos + foto)
        $libro = Libro::create($datosLibro);

        // 4. Sincronizamos los autores (¡esta línea tuya es clave y está excelente!)
        $libro->autores()->sync($data['autores']);

        return redirect()
            ->route('libros.index')
            ->with('success', __('libro.created'));
    }

    public function show(Libro $libro)
    {
        $libro->load(['categoria', 'autores']);

        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $libro->load('autores');
        $categorias = Categoria::query()->orderBy('nombre')->get();
        $autores = Autor::query()->orderBy('nombre')->get();

        return view('libros.edit', compact('libro', 'categorias', 'autores'));
    }

    public function update(Request $request, Libro $libro)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'isbn' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('libros', 'isbn')->ignore($libro->id),
            ],
            'anio_publicacion' => ['nullable', 'integer', 'min:0', 'max:' . now()->year],
            'resumen' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'autores' => ['required', 'array', 'min:1'],
            'autores.*' => ['required', 'distinct', 'exists:autores,id'],
            // Agregamos la validación de la imagen
            'portada' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'] 
        ]);

        // 1. Preparamos los datos básicos del libro a actualizar
        $datosLibro = [
            'titulo' => $data['titulo'],
            'isbn' => $data['isbn'] ?? null,
            'anio_publicacion' => $data['anio_publicacion'] ?? null,
            'resumen' => $data['resumen'] ?? null,
            'categoria_id' => $data['categoria_id'],
        ];

        // 2. Procesamos la nueva portada SI el usuario decidió cambiarla
        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            
            // Guardamos en Storage
            $path = $file->store('portadas', 'public');
            
            // Convertimos a Base64
            $contenido = file_get_contents($file);
            $base64 = base64_encode($contenido);
            $mime = $file->getMimeType();

            // Actualizamos la información de la imagen
            $datosLibro['nombre_archivo'] = $path;
            $datosLibro['base64'] = $base64;
            $datosLibro['mime'] = $mime;
        }

        // 3. Efectuamos la actualización en la base de datos
        $libro->update($datosLibro);

        // 4. Actualizamos la relación con los autores
        $libro->autores()->sync($data['autores']);

        return redirect()
            ->route('libros.index')
            ->with('success', __('libro.updated'));
    }

       public function destroy(Libro $libro)
{
    // 1. Primero verificamos que NO esté en un pedido activo (esto lo dejamos igual)
    if ($libro->pedido()->count() > 0) { 
        return redirect()->route('libros.index')->with('error', __('libro.error'));
    }
    
    // 2. Desvinculamos al libro de todos sus autores en la tabla 'autor_libro'
    $libro->autores()->detach(); 
    
    // 3. Ahora sí, con el camino despejado, borramos el libro
    $libro->delete();
    
    return redirect()->route('libros.index')->with('success', __('libro.deleted'));
}
    
}
