<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">{{ __('navigation.categorias') }}</h1>
            <a href="{{ route('categorias.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                {{ __('navigation.new_categoria') }}
            </a>
        </div>

        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.nombre') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.libros') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($categorias as $categoria)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $categoria->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $categoria->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $categoria->libros_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex justify-end space-x-3">
                                <a href="{{ route('categorias.show', $categoria) }}" class="text-blue-400 hover:text-blue-300 transition">{{ __('tables.ver') }}</a>
                                <a href="{{ route('categorias.edit', $categoria) }}" class="text-yellow-400 hover:text-yellow-300 transition">{{ __('tables.editar') }}</a>
                                <form action="{{ route('categorias.destroy', $categoria) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" 
                                            onclick="return confirm('{{ __('forms.confirm_delete_categoria') }}')">
                                        {{ __('tables.eliminar') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-400">{{ __('tables.no_hay_registros') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $categorias->links() }}
        </div>
    </div>
</x-app-layout>