<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">{{ __('forms.register_new_pedido') }}</h1>
            <p class="text-gray-400 mt-2">{{ __('forms.create_pedido') }}</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('pedidos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <x-form-select 
                    label="{{ __('tables.alumno') }}"
                    name="alumno_id"
                    :options="$alumnos->pluck('nombre', 'id')"
                    required
                    placeholder="{{ __('forms.select_alumno') }}"
                />

                <x-form-select 
                    label="{{ __('tables.libro') }}"
                    name="libro_id"
                    :options="$libros->pluck('titulo', 'id')"
                    required
                    placeholder="{{ __('forms.select_libro') }}"
                />

                <x-form-input 
                    label="{{ __('tables.fecha_pedido') }}"
                    name="fecha"
                    type="date"
                    value="{{ date('Y-m-d') }}"
                    required
                />

                <x-form-actions 
                    submitText="{{ __('forms.confirm_pedido') }}"
                    cancelRoute="{{ route('pedidos.index') }}"
                />
            </form>
        </div>
    </div>
</x-app-layout>