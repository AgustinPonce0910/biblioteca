@csrf

<x-form-input 
    label="{{ __('tables.nombre') }}"
    name="nombre"
    type="text"
    value="{{ $alumno->nombre ?? '' }}"
    required
/>

<x-form-input 
    label="{{ __('tables.apellido') }}"
    name="apellido"
    type="text"
    value="{{ $alumno->apellido ?? '' }}"
    required
/>

<x-form-input 
    label="{{ __('tables.dni') }}"
    name="dni"
    type="text"
    value="{{ $alumno->dni ?? '' }}"
/>

<x-form-input 
    label="{{ __('tables.direccion') }}"
    name="direccion"
    type="text"
    value="{{ $alumno->direccion ?? '' }}"
/>

<x-form-input 
    label="{{ __('tables.email') }}"
    name="email"
    type="email"
    value="{{ $alumno->email ?? '' }}"
/>

<x-form-input 
    label="{{ __('tables.telefono') }}"
    name="telefono"
    type="text"
    value="{{ $alumno->telefono ?? '' }}"
/>

<x-form-select 
    label="{{ __('tables.carrera') }}"
    name="carrera_id"
    :options="$carreras->pluck('nombre', 'id')"
    selected="{{ $alumno->carrera_id ?? '' }}"
    required
    placeholder="Selecciona una carrera"
/>

<x-form-file 
    label="{{ __('forms.alumno_info') }}"
    name="archivo_foto"
    accept="image/*"
    preview="{{ $alumno->foto ?? null }}"
    previewClass="w-24 h-24 object-cover rounded-full shadow"
    help="{{ __('forms.base64_saved') }}"
/>

<x-form-actions 
    submitText="{{ $buttonText }}"
    cancelRoute="{{ route('alumnos.index') }}"
/>