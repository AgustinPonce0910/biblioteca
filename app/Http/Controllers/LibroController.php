<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Autor;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LibroController extends Controller
{
    /**
     * Muestra la lista de libros con paginación.
     */
    public function index()
    {
        // Cambiamos get() por paginate(10) para que funcione el método ->links()
        $libros = Libro::with(['categoria', 'autores'])->paginate(10);
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        $autores = Autor::all();
        $categorias = Categoria::all();
        return view('libros.create', compact('autores', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'isbn' => 'required|string|unique:libros,isbn',
            'anio_publicacion' => 'required|integer',
            'categoria_id' => 'required|exists:categorias,id',
            'portada' => 'nullable|image|max:2048',
            'autores' => 'required|array',
        ]);

        $libro = new Libro($request->except('autores', 'portada'));

        if ($request->hasFile('portada')) {
            // Guardamos en storage/app/public/portadas
            $ruta = $request->file('portada')->store('portadas', 'public');
            $libro->portada = $ruta;
        }

        $libro->save();
        $libro->autores()->attach($request->autores);

        return redirect()->route('libros.index')->with('success', 'Libro creado con éxito.');
    }

    public function edit(Libro $libro)
    {
        $autores = Autor::all();
        $categorias = Categoria::all();
        return view('libros.edit', compact('libro', 'autores', 'categorias'));
    }

    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'isbn' => 'required|string|unique:libros,isbn,' . $libro->id,
            'anio_publicacion' => 'required|integer',
            'categoria_id' => 'required|exists:categorias,id',
            'portada' => 'nullable|image|max:2048',
            'autores' => 'required|array',
        ]);

        $libro->fill($request->except('autores', 'portada'));

        if ($request->hasFile('portada')) {
            // Borramos la vieja si existe
            if ($libro->portada) {
                Storage::disk('public')->delete($libro->portada);
            }
            $ruta = $request->file('portada')->store('portadas', 'public');
            $libro->portada = $ruta;
        }

        $libro->save();
        $libro->autores()->sync($request->autores);

        return redirect()->route('libros.index')->with('success', 'Libro actualizado.');
    }

public function destroy(Libro $libro)
{
    // 1. Limpiamos la tabla pivot (autores)
    $libro->autores()->detach();

    // 2. Limpiamos los pedidos
    // Si un libro tiene MUCHOS pedidos, usá $libro->pedidos()->delete(); (en plural)
    // Si es una relación 1 a 1, el código que tenés está bien.
    if ($libro->pedido) {
        $libro->pedido->delete();
    }

    // 3. Borramos la foto del Storage
    if ($libro->portada) {
        // Usamos el facade que ya importaste arriba
        if (Storage::disk('public')->exists($libro->portada)) {
            Storage::disk('public')->delete($libro->portada);
        }
    }

    // 4. Borramos el registro
    $libro->delete();

    return redirect()->route('libros.index')->with('success', 'Libro, autores vinculados y portada eliminados correctamente.');
}
}