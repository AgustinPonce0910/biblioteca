@csrf

<x-form-input 
    label="Nombre del Autor"
    name="nombre"
    type="text"
    value="{{ $autor->nombre ?? '' }}"
    required
/>

<x-form-textarea 
    label="Biografía"
    name="biografia"
    rows="5"
    value="{{ $autor->biografia ?? '' }}"
    placeholder="Escribe la biografía del autor"
/>

<x-form-actions 
    submitText="{{ $buttonText ?? 'Guardar' }}"
    cancelRoute="{{ route('autores.index') }}"
/>
