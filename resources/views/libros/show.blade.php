<x-app-layout>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $libro->titulo }}</h1>
                    <p class="text-gray-400 mt-2">Detalles del libro</p>
                </div>
                <a href="{{ route('libros.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition">
                    ← Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                @if($libro->portada)
                    <img src="{{ asset('storage/' . $libro->portada) }}" alt="{{ $libro->titulo }}" class="w-full rounded-lg shadow-lg mb-6 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-700 rounded-lg shadow-lg flex items-center justify-center mb-6">
                        <span class="text-gray-400 text-center">Sin portada</span>
                    </div>
                @endif

                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Información</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-400">ISBN</p>
                            <p class="text-white font-mono">{{ $libro->isbn ?: 'No informado' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Año de Publicación</p>
                            <p class="text-white">{{ $libro->anio_publicacion ?: 'No informado' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Categoría</p>
                            <p class="text-white">{{ $libro->categoria->nombre ?? 'Sin categoría' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Resumen</h3>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $libro->resumen ?: 'Sin resumen disponible' }}
                    </p>
                </div>

                <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Autores</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($libro->autores as $autor)
                            <div class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700 transition cursor-pointer">
                                {{ $autor->nombre }}
                            </div>
                        @empty
                            <p class="text-gray-400">No hay autores asociados</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>