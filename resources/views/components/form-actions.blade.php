@props(['submitText' => 'Guardar', 'cancelRoute' => null, 'submitClass' => 'bg-blue-600 hover:bg-blue-700'])

<div class="flex gap-3 mt-6">
    <button type="submit" class="flex-1 px-6 py-2 {{ $submitClass }} text-white font-medium rounded-lg transition">
        {{ $submitText }}
    </button>
    @if($cancelRoute)
        <a href="{{ $cancelRoute }}" class="flex-1 px-6 py-2 bg-gray-700 hover:bg-gray-600 text-gray-100 font-medium rounded-lg transition text-center">
            Cancelar
        </a>
    @endif
</div>
