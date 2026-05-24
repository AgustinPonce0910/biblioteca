<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Carrera;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with('carrera')->paginate(10); // Agregamos paginación
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        $carreras = Carrera::all();
        return view('alumnos.create', compact('carreras'));
    }

    public function store(Request $request)
    {
        // Agregamos un segundo array con los mensajes personalizados
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'archivo_foto' => 'nullable|image|max:5120', 
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'apellido.required' => 'El apellido es obligatorio.',
            'carrera_id.required' => 'Debes seleccionar una carrera.',
            'archivo_foto.image' => 'El archivo seleccionado debe ser una imagen.',
            'archivo_foto.max' => 'La imagen es muy pesada (máximo 5MB).',
        ]);

        $alumno = new Alumno($request->except('archivo_foto'));

        if ($request->hasFile('archivo_foto')) {
            $file = $request->file('archivo_foto');
            $base64 = base64_encode(file_get_contents($file));
            $alumno->foto = 'data:' . $file->getMimeType() . ';base64,' . $base64;
        }

        $alumno->save();

        return redirect()->route('alumnos.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function edit(Alumno $alumno)
    {
        $carreras = Carrera::all();
        return view('alumnos.edit', compact('alumno', 'carreras'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        // También aplicamos los mensajes aquí
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'archivo_foto' => 'nullable|image|max:5120',
        ], [
            'archivo_foto.image' => 'El archivo debe ser una imagen válida.',
            'archivo_foto.max' => 'La imagen no puede superar los 5MB.',
        ]);

        $alumno->fill($request->except('archivo_foto'));

        if ($request->hasFile('archivo_foto')) {
            $file = $request->file('archivo_foto');
            $base64 = base64_encode(file_get_contents($file));
            $alumno->foto = 'data:' . $file->getMimeType() . ';base64,' . $base64;
        }

        $alumno->save();

        return redirect()->route('alumnos.index')->with('success', 'Datos del alumno actualizados.');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado.');
    }
}