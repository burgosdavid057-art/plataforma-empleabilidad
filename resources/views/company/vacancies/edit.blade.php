<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Editar Vacante</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('company.vacancies.update', $vacancy) }}">
                @csrf @method('PUT')
                @include('company.vacancies._form', ['vacancy' => $vacancy])
                <div class="mt-4">
                    <x-input-label value="Estado" />
                    <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="open" {{ old('status', $vacancy->status) === 'open' ? 'selected' : '' }}>Abierta</option>
                        <option value="closed" {{ old('status', $vacancy->status) === 'closed' ? 'selected' : '' }}>Cerrada</option>
                    </select>
                </div>
                <div class="flex justify-end mt-4">
                    <x-primary-button>Guardar cambios</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
