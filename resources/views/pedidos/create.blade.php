<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Registrar Nuevo Pedido</h1>
            <p class="text-gray-400 mt-2">Crea un nuevo pedido de libros</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('pedidos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <x-form-select 
                    label="Alumno"
                    name="alumno_id"
                    :options="$alumnos->pluck('nombre', 'id')"
                    required
                    placeholder="Selecciona un alumno"
                />

                <x-form-select 
                    label="Libro"
                    name="libro_id"
                    :options="$libros->pluck('titulo', 'id')"
                    required
                    placeholder="Selecciona un libro"
                />

                <x-form-input 
                    label="Fecha de Pedido"
                    name="fecha"
                    type="date"
                    value="{{ date('Y-m-d') }}"
                    required
                />

                <x-form-actions 
                    submitText="Confirmar Pedido"
                    cancelRoute="{{ route('pedidos.index') }}"
                />
            </form>
        </div>
    </div>
</x-app-layout>