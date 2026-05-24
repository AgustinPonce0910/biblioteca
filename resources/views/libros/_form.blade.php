@csrf

<x-form-input 
    label="Título"
    name="titulo"
    type="text"
    value="{{ $libro->titulo ?? '' }}"
    required
/>

<x-form-input 
    label="ISBN"
    name="isbn"
    type="text"
    value="{{ $libro->isbn ?? '' }}"
    required
/>

<x-form-input 
    label="Año de Publicación"
    name="anio_publicacion"
    type="number"
    value="{{ $libro->anio_publicacion ?? date('Y') }}"
    required
/>

<x-form-select 
    label="Categoría"
    name="categoria_id"
    :options="$categorias->pluck('nombre', 'id')"
    selected="{{ $libro->categoria_id ?? '' }}"
    required
    placeholder="Selecciona una categoría"
/>

<x-form-select-multiple 
    label="Autores (selecciona uno o más)"
    name="autores"
    :options="$autores->pluck('nombre', 'id')"
    :selected="isset($libro) ? $libro->autores->pluck('id')->toArray() : []"
    required
/>

<x-form-textarea 
    label="Resumen"
    name="resumen"
    rows="4"
    value="{{ $libro->resumen ?? '' }}"
    placeholder="Escribe un resumen del libro"
/>

<x-form-file 
    label="Portada del Libro"
    name="portada"
    accept="image/*"
    preview="{{ $libro->portada ?? null }}"
    previewClass="w-20 h-32 object-cover rounded shadow"
    help="Formatos: JPG, PNG, GIF. Se guardará en el sistema de archivos"
/>

<x-form-actions 
    submitText="{{ $buttonText }}"
    cancelRoute="{{ route('libros.index') }}"
/>