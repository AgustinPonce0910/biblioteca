@csrf

<x-form-input 
    label="{{ __('tables.titulo') }}"
    name="titulo"
    type="text"
    value="{{ $libro->titulo ?? '' }}"
    required
/>

<x-form-input 
    label="{{ __('tables.isbn') }}"
    name="isbn"
    type="text"
    value="{{ $libro->isbn ?? '' }}"
    required
/>

<x-form-input 
    label="{{ __('tables.anio_publicacion') }}"
    name="anio_publicacion"
    type="number"
    value="{{ $libro->anio_publicacion ?? date('Y') }}"
    required
/>

<x-form-select 
    label="{{ __('tables.categoria') }}"
    name="categoria_id"
    :options="$categorias->pluck('nombre', 'id')"
    selected="{{ $libro->categoria_id ?? '' }}"
    required
    placeholder="{{ __('forms.select_category') }}"
/>

<x-form-select-multiple 
    label="{{ __('tables.autores_list') }}"
    name="autores"
    :options="$autores->pluck('nombre', 'id')"
    :selected="isset($libro) ? $libro->autores->pluck('id')->toArray() : []"
    required
/>

<x-form-textarea 
    label="{{ __('tables.resumen') }}"
    name="resumen"
    rows="4"
    value="{{ $libro->resumen ?? '' }}"
    placeholder="{{ __('forms.book_summary') }}"
/>

<x-form-file 
    label="{{ __('tables.portada') }}"
    name="portada"
    accept="image/*"
    preview="{{ $libro->portada ?? null }}"
    previewClass="w-20 h-32 object-cover rounded shadow"
    help="{{ __('forms.image_formats') }}"
/>

<x-form-actions 
    submitText="{{ $buttonText }}"
    cancelRoute="{{ route('libros.index') }}"
/>