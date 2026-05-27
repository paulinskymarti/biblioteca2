<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Carrera; // Importamos Carrera para el desplegable
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumnos = Alumno::with('carrera')->get(); 
    return view('alumnos.index', compact('alumnos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $carreras = Carrera::all();
         $alumno = new alumno();
        return view('alumnos.create', compact('carreras'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:alumnos',
            'nombre' => 'required',
            'apellido' => 'required',
            'direccion' => 'required',
            'carrera_id' => 'required|exists:carreras,id',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

       $datosAlumno = $request->all();

    // 2. Procesamos la imagen si el usuario subió una
    if ($request->hasFile('imagen')) {
        $file = $request->file('imagen'); 
        
        // Guardar en Storage 
        $path = $file->store('imagenes', 'public');
        
        // Convertir a Base64 [cite: 112, 113, 114, 115]
        $contenido = file_get_contents($file); 
        $base64 = base64_encode($contenido);
        
        // Obtener el tipo (Mime) [cite: 116]
        $mime = $file->getMimeType(); 

        // Guardamos los datos de la foto en nuestro arreglo antes de crear al alumno [cite: 119, 120, 121]
        $datosAlumno['nombre_archivo'] = $path;
        $datosAlumno['base64'] = $base64;
        $datosAlumno['mime'] = $mime;
    }

    // 3. Creamos el alumno con foto y todo
    Alumno::create($datosAlumno);

    return redirect()->route('alumnos.index')->with('success',__('alumno.created'));
}

    /**
     * Display the specified resource.
     */
    public function show(Alumno $alumno)
    {
        return view('alumnos.show', compact('alumno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumno $alumno)
    {
        $carreras = Carrera::all();
        return view('alumnos.edit', compact('alumno', 'carreras'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumno $alumno)
    {
        // 1. Validamos los datos (fijate que el DNI ignora el del alumno actual para no dar error)
        $request->validate([
            'dni' => 'required|unique:alumnos,dni,' . $alumno->id,
            'nombre' => 'required',
            'apellido' => 'required',
            'direccion' => 'required',
            'carrera_id' => 'required|exists:carreras,id',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Copiamos todos los datos que vienen del formulario
        $datosAlumno = $request->all();

        // 2. Verificamos si el usuario subió una foto NUEVA al editar
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            
            // Guardar en Storage
            $path = $file->store('imagenes', 'public');
            
            // Convertir a Base64
            $contenido = file_get_contents($file);
            $base64 = base64_encode($contenido);
            
            // Obtener el tipo (Mime)
            $mime = $file->getMimeType();

            // Actualizamos los datos de la foto en nuestro arreglo
            $datosAlumno['nombre_archivo'] = $path;
            $datosAlumno['base64'] = $base64;
            $datosAlumno['mime'] = $mime;
        }

        // 3. Actualizamos al alumno en la base de datos
        $alumno->update($datosAlumno);

        return redirect()->route('alumnos.index')->with('success', __('alumno.updated'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumno $alumno)
{
    // Verificamos si tiene pedidos asociados
    if ($alumno->pedidos()->count() > 0) {
        return redirect()->route('alumnos.index')->with('error', __('alumno.error'));
    }
    
    $alumno->delete();
    return redirect()->route('alumnos.index')->with('success', __('alumno.deleted'));
}
}
