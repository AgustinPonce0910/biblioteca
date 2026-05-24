<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Imagen; // Importamos el modelo para poder usarlo
use Illuminate\Support\Facades\Storage; // Importamos el soporte para archivos

class ImagenController extends Controller
{
    /**
     * Muestra una lista de las imágenes.
     */
    public function index()
    {
        $imagenes = Imagen::all();
        return view('imagenes.index', compact('imagenes'));
    }

    /**
     * Muestra el formulario para crear (subir) una imagen.
     */
    public function create()
    {
        return view('imagenes.create');
    }

    /**
     * Guarda la imagen según el tipo (Libro -> Storage / Alumno -> BDD).
     */
    public function store(Request $request)
    {
        // Validamos que venga un archivo y el tipo
        $request->validate([
            'archivo' => 'required|image|max:2048',
            'tipo' => 'required|in:libro,alumno',
        ]);

        $imagen = new Imagen();
        $imagen->tipo = $request->tipo;

        if ($request->tipo === 'libro') {
            // LÓGICA PARA LIBROS: Guardar en Storage
            // El archivo se guarda en storage/app/public/libros
            $ruta = $request->file('archivo')->store('libros', 'public');
            $imagen->nombre_archivo = $ruta;
        } else {
            // LÓGICA PARA ALUMNOS: Guardar en BDD (Base64)
            $file = $request->file('archivo');
            $contenido = file_get_contents($file);
            $base64 = base64_encode($contenido);
            
            // Armamos el string completo para el src de la imagen
            $imagen->base64_data = 'data:' . $file->getMimeType() . ';base64,' . $base64;
        }

        $imagen->save();

        return redirect()->route('imagenes.index')->with('success', 'Imagen guardada con éxito.');
    }

    /**
     * Muestra una imagen específica.
     */
    public function show(string $id)
    {
        $imagen = Imagen::findOrFail($id);
        return view('imagenes.show', compact('imagen'));
    }

    /**
     * Este método podrías usarlo si querés cambiar una imagen existente.
     */
    public function edit(string $id)
    {
        $imagen = Imagen::findOrFail($id);
        return view('imagenes.edit', compact('imagen'));
    }

    /**
     * Actualiza la imagen en la base de datos.
     */
    public function update(Request $request, string $id)
    {
        // Aquí iría una lógica similar al store pero actualizando el registro $id
    }

    /**
     * Elimina la imagen y, si es un libro, también el archivo físico.
     */
    public function destroy(string $id)
    {
        $imagen = Imagen::findOrFail($id);

        // Si es tipo libro, borramos el archivo del storage para no dejar basura
        if ($imagen->tipo === 'libro' && $imagen->nombre_archivo) {
            Storage::disk('public')->delete($imagen->nombre_archivo);
        }

        $imagen->delete();

        return redirect()->route('imagenes.index')->with('success', 'Imagen eliminada.');
    }
}