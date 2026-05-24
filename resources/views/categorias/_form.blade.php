@csrf

<x-form-input 
    label="Nombre de la Categoría"
    name="nombre"
    type="text"
    value="{{ $categoria->nombre ?? '' }}"
    required
/>

<x-form-textarea 
    label="Descripción"
    name="descripcion"
    rows="4"
    value="{{ $categoria->descripcion ?? '' }}"
    placeholder="Describe esta categoría"
/>

<x-form-actions 
    submitText="{{ $buttonText ?? 'Guardar' }}"
    cancelRoute="{{ route('categorias.index') }}"
/>
