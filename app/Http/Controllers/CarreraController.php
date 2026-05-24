<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
public function index()
{
    // Cambia Carrera::all() por esto:
    $carreras = Carrera::paginate(10); 
    
    return view('carreras.index', compact('carreras'));
}

    public function create()
    {
        return view('carreras.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
        ]);

        Carrera::create($request->all());
        return redirect()->route('carreras.index');
    }

    public function show(Carrera $carrera)
    {
        return view('carreras.show', compact('carrera'));
    }

   public function edit(Carrera $carrera)
    {
    // Esto es lo que llama a la vista que acabamos de crear
    return view('carreras.edit', compact('carrera'));
    }

public function update(Request $request, Carrera $carrera)
{
    // Aquí es donde salta el error si 'nombre' no llega o llega vacío
    $request->validate([
        'nombre' => 'required|string|max:255',
    ]);

    $carrera->update($request->all());

    return redirect()->route('carreras.index')->with('success', 'Carrera actualizada.');
}

    public function destroy(Carrera $carrera)
    {
        $carrera->delete();
        return redirect()->route('carreras.index');
    }
}