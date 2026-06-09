<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Nueva Evaluación</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.evaluations.store') }}">
                @csrf
                <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                    <div>
                        <x-input-label value="Título *" />
                        <x-text-input name="title" class="block mt-1 w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label value="Descripción" />
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Instrucciones para el candidato" />
                        <textarea name="instructions" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('instructions') }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Tiempo límite (minutos, opcional)" />
                        <x-text-input type="number" name="time_limit_minutes" class="block mt-1 w-32" :value="old('time_limit_minutes')" min="5" max="180" />
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>Crear y agregar preguntas</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
