<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Panel de Administración</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @foreach([
                    ['label' => 'Usuarios totales',      'value' => $stats['total_users'],       'color' => 'indigo'],
                    ['label' => 'Candidatos',             'value' => $stats['total_candidates'],  'color' => 'blue'],
                    ['label' => 'Empresas registradas',  'value' => $stats['total_companies'],   'color' => 'violet'],
                    ['label' => 'Evaluaciones completadas','value'=> $stats['evaluations_taken'],'color' => 'green'],
                    ['label' => 'Puntaje promedio',      'value' => $stats['avg_score'],         'color' => 'yellow'],
                    ['label' => 'Empresas verificadas',  'value' => $stats['active_companies'],  'color' => 'teal'],
                ] as $stat)
                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        <p class="text-3xl font-bold text-{{ $stat['color'] }}-600 mt-1">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Quick links -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('admin.users.index') }}" class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition-shadow">
                    <p class="font-semibold text-gray-800">Gestionar usuarios</p>
                    <p class="text-sm text-gray-500 mt-1">Ver, activar/desactivar y filtrar usuarios por rol.</p>
                </a>
                <a href="{{ route('admin.evaluations.index') }}" class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition-shadow">
                    <p class="font-semibold text-gray-800">Gestionar evaluaciones</p>
                    <p class="text-sm text-gray-500 mt-1">Crear y editar evaluaciones con sus preguntas.</p>
                </a>
                <a href="{{ route('admin.evaluations.create') }}" class="bg-indigo-600 rounded-xl p-5 hover:bg-indigo-700 transition-colors">
                    <p class="font-semibold text-white">Nueva evaluación</p>
                    <p class="text-sm text-indigo-200 mt-1">Crear una nueva evaluación de competencias.</p>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
