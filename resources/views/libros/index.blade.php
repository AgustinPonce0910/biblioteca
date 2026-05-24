<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">{{ __('navigation.libros') }}</h1>
            <a href="{{ route('libros.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                {{ __('navigation.new_libro') }}
            </a>
        </div>

        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-700 text-gray-300 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">{{ __('tables.portada') }}</th>
                        <th class="px-6 py-3">{{ __('tables.titulo') }}</th>
                        <th class="px-6 py-3">{{ __('tables.isbn') }}</th>
                        <th class="px-6 py-3">{{ __('tables.categoria') }}</th>
                        <th class="px-6 py-3">{{ __('tables.autores') }}</th>
                        <th class="px-6 py-3">{{ __('tables.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($libros as $libro)
                    <tr class="hover:bg-gray-750 transition">
                        <td class="px-6 py-4">
                            @if($libro->portada)
                                <img src="{{ asset('storage/' . $libro->portada) }}" class="w-12 h-12 object-cover rounded shadow">
                            @else
                                <span class="text-gray-500 text-sm italic">{{ __('tables.sin_imagen') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-200 font-medium">{{ $libro->titulo }}</td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $libro->isbn }}</td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $libro->categoria->nombre ?? __('tables.sin_categoria') }}</td>
                        <td class="px-6 py-4">
                            @foreach($libro->autores as $autor)
                                <span class="inline-block px-2 py-1 rounded text-xs font-medium bg-gray-600 text-gray-200 mr-1 mb-1">
                                    {{ $autor->nombre }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-sm font-medium flex space-x-3">
                            <a href="{{ route('libros.edit', $libro) }}" class="text-yellow-400 hover:text-yellow-300">{{ __('tables.editar') }}</a>
                            <form action="{{ route('libros.destroy', $libro) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('{{ __('forms.confirm_delete_libro') }}')">{{ __('tables.eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $libros->links() }}
        </div>
    </div>
</x-app-layout>