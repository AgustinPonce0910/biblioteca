<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">{{ __('forms.edit_carrera') }}</h1>
            <p class="text-gray-400 mt-2">{{ __('forms.update_carrera_info') }}</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('carreras.update', $carrera) }}" method="POST">
                @csrf
                @method('PUT')

                <x-form-input 
                    label="{{ __('tables.nombre_carrera') }}"
                    name="nombre"
                    type="text"
                    value="{{ $carrera->nombre }}"
                    required
                />

                <x-form-textarea 
                    label="{{ __('tables.descripcion') }}"
                    name="descripcion"
                    rows="4"
                    value="{{ $carrera->descripcion }}"
                    placeholder="{{ __('forms.sin_descripcion') }}"
                />

                <x-form-actions 
                    submitText="{{ __('forms.update_carrera') }}"
                    cancelRoute="{{ route('carreras.index') }}"
                />
            </form>
        </div>
    </div>
</x-app-layout>