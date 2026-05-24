<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Nueva Carrera</h1>
            <p class="text-gray-400 mt-2">Crea una nueva carrera en el sistema</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('carreras.store') }}" method="POST">
                @csrf
                <x-form-input 
                    label="Nombre de la Carrera"
                    name="nombre"
                    type="text"
                    required
                />

                <x-form-textarea 
                    label="Descripción"
                    name="descripcion"
                    rows="4"
                    placeholder="Describe la carrera"
                />

                <x-form-actions 
                    submitText="Guardar Carrera"
                    cancelRoute="{{ route('carreras.index') }}"
                />
            </form>
        </div>
    </div>
</x-app-layout>