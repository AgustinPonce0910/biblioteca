@csrf

<x-form-input 
    label="{{ __('tables.autor_full_name') }}"
    name="nombre"
    type="text"
    value="{{ $autor->nombre ?? '' }}"
    required
/>

<x-form-textarea 
    label="{{ __('tables.biografia') }}"
    name="biografia"
    rows="5"
    value="{{ $autor->biografia ?? '' }}"
    placeholder="{{ __('forms.books_by_author') }}"
/>

<x-form-actions 
    submitText="{{ $buttonText ?? __('forms.save') }}"
    cancelRoute="{{ route('autores.index') }}"
/>
