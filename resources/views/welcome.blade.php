<x-app-layout>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
    
    <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">Panel de Control</h1>
    <p class="text-lg text-gray-400 mb-8">Biblioteca I.S.F.T. N° 38</p>
    
    <div class="border-t border-gray-700 mb-10 max-w-4xl mx-auto"></div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">📚</div>
            <h4 class="text-xl font-bold text-white mb-1">Libros</h4>
            <p class="text-gray-400 text-sm mb-6">Gestión de catálogo</p>
            <a href="{{ route('libros.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">🤝</div>
            <h4 class="text-xl font-bold text-white mb-1">Préstamos</h4>
            <p class="text-gray-400 text-sm mb-6">Control de entregas</p>
            <a href="{{ route('pedidos.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">🎓</div>
            <h4 class="text-xl font-bold text-white mb-1">Alumnos</h4>
            <p class="text-gray-400 text-sm mb-6">Padrón de estudiantes</p>
            <a href="{{ route('alumnos.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">✍️</div>
            <h4 class="text-xl font-bold text-white mb-1">Autores</h4>
            <p class="text-gray-400 text-sm mb-6">Base de datos</p>
            <a href="{{ route('autores.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">🏷️</div>
            <h4 class="text-xl font-bold text-white mb-1">Categorías</h4>
            <p class="text-gray-400 text-sm mb-6">Géneros y tipos</p>
            <a href="{{ route('categorias.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 flex flex-col shadow-lg">
            <div class="text-4xl mb-3">🏫</div>
            <h4 class="text-xl font-bold text-white mb-1">Carreras</h4>
            <p class="text-gray-400 text-sm mb-6">Administrar carreras</p>
            <a href="{{ route('carreras.index') }}" class="mt-auto block w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-colors">
                Entrar
            </a>
        </div>

    </div>
</div>
</x-app-layout>