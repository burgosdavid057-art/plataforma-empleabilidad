<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Evaluaciones</h2>
            <a href="{{ route('admin.evaluations.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">+ Nueva</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($evaluations as $evaluation)
                <div class="bg-white rounded-xl shadow-sm p-5 mb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-800">{{ $evaluation->title }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $evaluation->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $evaluation->is_active ? 'Activa' : 'Inactiva' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">{{ $evaluation->questions_count }} preguntas · v{{ $evaluation->version }}</p>
                    </div>
                    <a href="{{ route('admin.evaluations.edit', $evaluation) }}" class="text-sm text-indigo-600 hover:underline">Editar</a>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500">
                    No hay evaluaciones creadas todavía.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
