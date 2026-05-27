<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carreras = Carrera::all();
        return view('carreras.index', compact('carreras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('carreras.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required'
        ]);

        Carrera::create($request->all());
        return redirect()->route('carreras.index')->with('success',__('carrera.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrera $carrera)
    {
        // Bonus de profe: aprovechamos la relación para mostrar qué alumnos tiene esta carrera
        $carrera->load('alumnos'); 
        return view('carreras.show', compact('carrera'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carrera $carrera)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required'
        ]);

        $carrera->update($request->all());
        return redirect()->route('carreras.index')->with('success', __('carrera.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrera $carrera)
{
    // Verificamos si tiene alumnos asociados
    if ($carrera->alumnos()->count() > 0) {
        return redirect()->route('carreras.index')->with('error', __('carrera.error'));
    }
    
    $carrera->delete();
    return redirect()->route('carreras.index')->with('success', __('carrera.deleted'));
}
}
