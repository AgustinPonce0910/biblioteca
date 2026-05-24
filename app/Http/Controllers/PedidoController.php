<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Alumno;
use App\Models\Libro;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        // Cargamos las relaciones para evitar lentitud
    $pedidos = Pedido::paginate(10); 

    return view('pedidos.index', compact('pedidos'));
    }

    public function create()
{
    $alumnos = Alumno::all();
    
    // Solo traemos los libros que NO están en la tabla de pedidos
    $libros = Libro::whereDoesntHave('pedido')->get(); 
    
    return view('pedidos.create', compact('alumnos', 'libros'));
}

    public function store(Request $request)
{
    $request->validate([
        'alumno_id' => 'required|exists:alumnos,id',
        'libro_id'  => 'required|exists:libros,id|unique:pedidos,libro_id', // <-- Agregamos unique aquí
        'fecha'     => 'required|date',
    ], [
        'libro_id.unique' => 'Este libro ya se encuentra en préstamo activo.',
    ]);

    Pedido::create($request->all());
    return redirect()->route('pedidos.index');
}

    public function edit(Pedido $pedido)
    {
        $alumnos = Alumno::all();
        $libros = Libro::all();
        return view('pedidos.edit', compact('pedido', 'alumnos', 'libros'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'libro_id' => 'required|exists:libros,id',
            'fecha' => 'required|date',
        ]);

        $pedido->update($request->all());
        return redirect()->route('pedidos.index');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('pedidos.index');
    }
}