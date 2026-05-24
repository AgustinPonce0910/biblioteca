<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Subir Nueva Imagen</h4>
                </div>
                <div class="card-body text-gray-900">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('imagenes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="tipo" class="form-label">¿Para quién es la imagen?</label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="" selected disabled>Seleccionar tipo...</option>
                                <option value="libro">Libro (Se guarda en Storage)</option>
                                <option value="alumno">Alumno (Se guarda en BDD como Base64)</option>
                            </select>
                            <small class="text-muted">Los libros guardan la ruta, los alumnos el código de la imagen.</small>
                        </div>

                        <div class="mb-3">
                            <label for="archivo" class="form-label">Seleccionar Imagen</label>
                            <input type="file" name="archivo" id="archivo" class="form-control" accept="image/*" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Guardar Imagen</button>
                            <a href="{{ route('imagenes.index') }}" class="btn btn-secondary">Volver al listado</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>