<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">Préstamos de Libros (Pedidos)</h1>
            <a href="{{ route('pedidos.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                Nuevo Pedido
            </a>
        </div>

        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Alumno</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Libro</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($pedidos as $pedido)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $pedido->fecha }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $pedido->alumno->apellido }}, {{ $pedido->alumno->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $pedido->libro->titulo }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" 
                                            onclick="return confirm('¿Confirmar la devolución de este libro?')">
                                        Devolver
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $pedidos->links() }}
        </div>
    </div>
</x-app-layout>