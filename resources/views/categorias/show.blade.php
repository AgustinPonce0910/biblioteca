<x-app-layout>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $categoria->nombre }}</h1>
                    <p class="text-gray-400 mt-2">Detalles de la categoría</p>
                </div>
                <a href="{{ route('categorias.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition">
                    ← Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Información</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-400 text-sm">ID</p>
                            <p class="text-white font-medium">{{ $categoria->id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Total de Libros</p>
                            <p class="text-white font-medium">{{ $categoria->libros->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Descripción</h3>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $categoria->descripcion ?: 'Sin descripción disponible' }}
                    </p>
                </div>

                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Libros de esta Categoría</h3>
                    @forelse($categoria->libros as $libro)
                        <div class="border-b border-gray-700 py-4 last:border-b-0 flex items-start gap-4">
                            @if($libro->portada)
                                <img src="{{ asset('storage/' . $libro->portada) }}" alt="{{ $libro->titulo }}" class="w-12 h-16 object-cover rounded shadow">
                            @else
                                <div class="w-12 h-16 bg-gray-700 rounded flex items-center justify-center">
                                    <span class="text-xs text-gray-400">Sin imagen</span>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="text-white font-medium hover:text-blue-400">
                                    <a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a>
                                </h4>
                                <p class="text-gray-400 text-sm">ISBN: {{ $libro->isbn }}</p>
                                <p class="text-gray-500 text-xs">{{ $libro->anio_publicacion }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 py-4">No hay libros asociados a esta categoría.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>