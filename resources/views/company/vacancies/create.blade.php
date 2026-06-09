<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Nueva Vacante</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('company.vacancies.store') }}">
                @csrf
                @include('company.vacancies._form')
                <div class="flex justify-end mt-4">
                    <x-primary-button>Publicar vacante</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
