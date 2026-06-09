<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Mi Reporte de Competencias</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Evaluacion: {{ $report->candidateEvaluation->evaluation->title }}
                    &middot; {{ $report->generated_at?->format('d/m/Y H:i') ?? 'En proceso...' }}
                </p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('candidate.report.pdf', $report) }}" class="btn-secondary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Descargar PDF
                </a>
                <form method="POST" action="{{ route('candidate.profile.visibility') }}">
                    @csrf
                    @php $visible = auth()->user()->candidateProfile->is_visible_to_companies; @endphp
                    <button type="submit" class="{{ $visible ? 'btn-secondary' : 'btn-primary' }} text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($visible)
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            @endif
                        </svg>
                        {{ $visible ? 'Ocultar a empresas' : 'Hacer visible a empresas' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Puntaje general --}}
        @php
            $scoreColor = match($report->score_color) {
                'green'  => ['text' => 'text-emerald-600', 'bg' => 'bg-emerald-50',  'border' => 'border-emerald-200'],
                'blue'   => ['text' => 'text-blue-600',    'bg' => 'bg-blue-50',     'border' => 'border-blue-200'],
                'yellow' => ['text' => 'text-amber-600',   'bg' => 'bg-amber-50',    'border' => 'border-amber-200'],
                default  => ['text' => 'text-red-600',     'bg' => 'bg-red-50',      'border' => 'border-red-200'],
            };
        @endphp
        <div class="card text-center border {{ $scoreColor['border'] }} {{ $scoreColor['bg'] }}">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Puntaje General</p>
            <p class="text-7xl font-bold {{ $scoreColor['text'] }} leading-none">
                {{ number_format($report->overall_score, 0) }}
            </p>
            <p class="text-base font-semibold text-slate-700 mt-2">{{ $report->score_label }}</p>
            <p class="text-xs text-slate-400 mt-1">sobre 100 puntos</p>
        </div>

        {{-- Visibilidad --}}
        @php $visible = auth()->user()->candidateProfile->is_visible_to_companies; @endphp
        @if(!$visible)
            <div class="card border-amber-100 bg-amber-50/50">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-amber-800">
                        Tu perfil esta <strong>oculto</strong> para las empresas. Hazlo visible para que puedan encontrarte y postularte a vacantes.
                    </p>
                </div>
            </div>
        @endif

        {{-- Competencias --}}
        <div class="card">
            <p class="section-title">Competencias evaluadas</p>
            <div class="space-y-4">
                @foreach($report->competency_scores ?? [] as $category => $score)
                    @php
                        $isStrength    = in_array($category, $report->strengths ?? []);
                        $isImprovement = in_array($category, $report->improvement_areas ?? []);
                        $bar = $isStrength ? 'bg-emerald-500' : ($isImprovement ? 'bg-red-400' : 'bg-blue-500');
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-sm font-semibold text-slate-700 capitalize">
                                {{ str_replace('_', ' ', $category) }}
                            </span>
                            <div class="flex items-center gap-2">
                                @if($isStrength)
                                    <span class="badge badge-green text-xs">Fortaleza</span>
                                @elseif($isImprovement)
                                    <span class="badge badge-red text-xs">A mejorar</span>
                                @endif
                                <span class="text-sm font-bold text-slate-600">{{ number_format($score, 0) }}%</span>
                            </div>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5">
                            <div class="{{ $bar }} h-2.5 rounded-full transition-all" style="width: {{ $score }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recomendaciones --}}
        @if(!empty($report->recommendations))
            <div class="card">
                <p class="section-title">Plan de desarrollo recomendado</p>
                <div class="space-y-4">
                    @foreach($report->recommendations as $area => $text)
                        <div class="flex gap-3">
                            <div class="w-1 bg-brand-400 rounded-full shrink-0"></div>
                            <div>
                                <p class="text-xs font-bold text-brand-600 uppercase tracking-wide mb-1">
                                    {{ str_replace('_', ' ', $area) }}
                                </p>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Acciones --}}
        <div class="card">
            <p class="section-title">Siguientes pasos</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('candidate.vacancies.index') }}" class="card-hover block p-4">
                    <p class="font-semibold text-slate-800 text-sm">Explorar vacantes</p>
                    <p class="text-xs text-slate-500 mt-1">Postulate a cargos que coincidan con tu perfil.</p>
                </a>
                <a href="{{ route('candidate.profile.edit') }}" class="card-hover block p-4">
                    <p class="font-semibold text-slate-800 text-sm">Mejorar mi perfil</p>
                    <p class="text-xs text-slate-500 mt-1">Agrega mas experiencia y formacion academica.</p>
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
