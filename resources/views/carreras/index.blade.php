<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">{{ __('navigation.carreras') }}</h1>
            <a href="{{ route('carreras.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                {{ __('navigation.new_carrera') }}
            </a>
        </div>

        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">{{ __('tables.nombre') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">{{ __('tables.descripcion') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-300 uppercase">{{ __('tables.acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($carreras as $carrera)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $carrera->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $carrera->nombre }}</td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $carrera->descripcion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex justify-end space-x-3">
                                <a href="{{ route('carreras.edit', $carrera) }}" class="text-yellow-400 hover:text-yellow-300 transition">{{ __('tables.editar') }}</a>
                                <form action="{{ route('carreras.destroy', $carrera) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" 
                                            onclick="return confirm('{{ __('forms.confirm_delete_carrera') }}')">
                                        {{ __('tables.eliminar') }}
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
            {{ $carreras->links() }}
        </div>
    </div>
</x-app-layout>