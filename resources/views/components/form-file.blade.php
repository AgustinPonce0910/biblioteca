@props(['label', 'name', 'accept' => '*', 'required' => false, 'help' => '', 'preview' => null, 'previewClass' => 'w-24 h-24 object-cover rounded shadow'])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-300 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-400">*</span>
            @endif
        </label>
    @endif
    
    @if($preview)
        <div class="mb-3">
            @if(str_starts_with($preview, 'data:') || filter_var($preview, FILTER_VALIDATE_URL))
                <img src="{{ $preview }}" alt="Preview" class="{{ $previewClass }}">
            @else
                <img src="{{ asset('storage/' . $preview) }}" alt="Preview" class="{{ $previewClass }}">
            @endif
            <p class="text-xs text-gray-400 mt-2">Archivo actual guardado</p>
        </div>
    @endif
    
    <input 
        type="file"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="{{ $accept }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-300 cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition']) }}
    >
    @error($name)
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
    @if($help)
        <p class="mt-1 text-xs text-gray-400">{{ $help }}</p>
    @endif
</div>
