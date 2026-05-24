<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Nueva Categoría</h1>
            <p class="text-gray-400 mt-2">Crea una nueva categoría para clasificar libros</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('categorias.store') }}" method="POST">
                @include('categorias._form', ['buttonText' => 'Crear Categoría'])
            </form>
        </div>
    </div>
</x-app-layout>