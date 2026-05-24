<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">{{ __('navigation.list_alumnos') }}</h1>
            <a href="{{ route('alumnos.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                {{ __('navigation.new_alumno') }}
            </a>
        </div>

        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.dni') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.alumno_full_name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.direccion') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.carrera') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">{{ __('tables.acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($alumnos as $alumno)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $alumno->dni }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $alumno->apellido }}, {{ $alumno->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $alumno->direccion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $alumno->carrera->nombre ?? __('tables.sin_carrera') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-3">
                                <a href="{{ route('alumnos.edit', $alumno) }}" class="text-yellow-400 hover:text-yellow-300 transition">{{ __('tables.editar') }}</a>
                                <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" 
                                            onclick="return confirm('{{ __('forms.confirm_delete_alumno') }}')">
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
            {{ $alumnos->links() }}
        </div>
    </div>
</x-app-layout>