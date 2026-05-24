<x-app-layout>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-900 dark:text-gray-100">Galería de Imágenes</h1>
        <a href="{{ route('imagenes.create') }}" class="btn btn-primary">Subir Nueva Imagen</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Vista Previa</th>
                        <th>Origen del Dato</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-900 dark:text-gray-100">
                    @foreach($imagenes as $imagen)
                    <tr>
                        <td>{{ $imagen->id }}</td>
                        <td>
                            <span class="badge {{ $imagen->tipo == 'libro' ? 'bg-info' : 'bg-success' }}">
                                {{ strtoupper($imagen->tipo) }}
                            </span>
                        </td>
                        <td>
                            @if($imagen->tipo == 'libro')
                                <img src="{{ asset('storage/' . $imagen->nombre_archivo) }}" 
                                     alt="Portada Libro" style="width: 100px; height: auto;" class="img-thumbnail">
                            @else
                                <img src="{{ $imagen->base64_data }}" 
                                     alt="Foto Alumno" style="width: 100px; height: auto;" class="img-thumbnail">
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $imagen->tipo == 'libro' ? 'Path: ' . $imagen->nombre_archivo : 'Dato: Base64 String' }}
                            </small>
                        </td>
                        <td>
                            <form action="{{ route('imagenes.destroy', $imagen->id) }}" method="POST" onsubmit="return confirm('¿Borrar imagen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($imagenes->isEmpty())
        <p class="text-center mt-3 text-gray-900 dark:text-gray-100">No hay imágenes cargadas todavía.</p>
    @endif

</div>
</x-app-layout>