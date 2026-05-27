<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Alumno;
use App\Models\Libro;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traemos los pedidos con sus relaciones (Alumno y Libro)
        $pedidos = Pedido::with(['alumno', 'libro'])->get();
        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alumnos = Alumno::all();
        // Magia de Eloquent: Trae todos los libros que NO tengan un pedido asociado
        $libros = Libro::doesntHave('pedido')->get(); 
        $pedido = new Pedido(); 
        
        return view('pedidos.create', compact('alumnos', 'libros', 'pedido'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            // Agregamos unique:pedidos,libro_id
            'libro_id'  => 'required|exists:libros,id|unique:pedidos,libro_id', 
            'fecha'     => 'required|date'
        ]);

        Pedido::create($request->all());
        return redirect()->route('pedidos.index')->with('success', __('pedido.created'));
    }
    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Pedido $pedido)
    {
        $alumnos = Alumno::all();
        
        // Traemos los libros que no tienen pedido...
        // O (orWhere) el libro que corresponde al pedido que estamos editando actualmente
        $libros = Libro::whereDoesntHave('pedido')
                       ->orWhere('id', $pedido->libro_id)
                       ->get();
                       
        return view('pedidos.edit', compact('pedido', 'alumnos', 'libros'));
    }

    /**
     * Update the specified resource in storage.
     */
   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('pedidos.index')->with('success', __('pedido.deleted'));
    }
}
