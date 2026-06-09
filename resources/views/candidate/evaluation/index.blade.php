<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Evaluación de Competencias</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(! $evaluation)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
                    <p class="text-yellow-800 font-medium">No hay evaluaciones activas en este momento.</p>
                    <p class="text-yellow-600 text-sm mt-1">El equipo de administración publicará una evaluación próximamente.</p>
                </div>
            @elseif($attempt && $attempt->status === 'completed')
                <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                    <p class="text-green-800 font-semibold text-lg">¡Ya completaste la evaluación!</p>
                    <p class="text-green-700 mt-1">Puntaje obtenido: <strong>{{ number_format($attempt->total_score, 1) }} / 100</strong></p>
                    <a href="{{ route('candidate.report.show', $attempt->report) }}" class="mt-4 inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-indigo-700">
                        Ver mi reporte
                    </a>
                </div>
            @else
                @php $pct = $profile?->completion_percentage ?? 0; @endphp
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 text-lg">{{ $evaluation->title }}</h3>
                    @if($evaluation->description)
                        <p class="text-gray-600 text-sm mt-2">{{ $evaluation->description }}</p>
                    @endif
                    @if($evaluation->time_limit_minutes)
                        <p class="text-xs text-gray-500 mt-1">Tiempo límite: {{ $evaluation->time_limit_minutes }} minutos</p>
                    @endif

                    <div class="mt-6 border-t pt-4">
                        @if($pct < 80)
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-4">
                                <p class="text-orange-800 text-sm font-medium">Completa tu perfil al 80% para desbloquear la evaluación.</p>
                                <div class="mt-2 flex items-center gap-2">
                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                        <div class="bg-orange-400 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-xs text-orange-700 font-medium">{{ $pct }}%</span>
                                </div>
                                <a href="{{ route('candidate.profile.edit') }}" class="text-sm text-indigo-600 hover:underline mt-2 inline-block">Completar perfil →</a>
                            </div>
                        @else
                            @if($attempt && $attempt->status === 'in_progress')
                                <p class="text-sm text-blue-700 mb-3">Tienes una evaluación en progreso.</p>
                                <a href="{{ route('candidate.evaluation.show', $attempt) }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-indigo-700">
                                    Continuar evaluación
                                </a>
                            @else
                                @if($evaluation->instructions)
                                    <div class="prose prose-sm text-gray-600 mb-4">
                                        <strong>Instrucciones:</strong><br>{{ $evaluation->instructions }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('candidate.evaluation.start', $evaluation) }}">
                                    @csrf
                                    <x-primary-button>Iniciar evaluación</x-primary-button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
