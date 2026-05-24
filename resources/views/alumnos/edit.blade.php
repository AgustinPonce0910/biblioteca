<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">{{ __('forms.edit_alumno') }}</h1>
            <p class="text-gray-400 mt-2">{{ __('forms.update_alumno_info') }}</p>
        </div>

        <div class="bg-gray-800 shadow-xl rounded-lg border border-gray-700 p-8">
            <form action="{{ route('alumnos.update', $alumno) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @include('alumnos._form', ['buttonText' => __('forms.update_alumno')])
            </form>
        </div>
    </div>
</x-app-layout>