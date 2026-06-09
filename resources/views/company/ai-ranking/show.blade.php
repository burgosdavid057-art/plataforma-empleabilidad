<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('company.vacancies.index') }}"
                   class="text-slate-400 hover:text-slate-600 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Analisis IA de Candidatos</h1>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Vacante: <span class="font-semibold text-slate-700">{{ $vacancy->title }}</span>
                        &nbsp;&middot;&nbsp; {{ $vacancy->location }} &nbsp;&middot;&nbsp; {{ ucfirst($vacancy->modality) }}
                    </p>
                </div>
            </div>

            @if(!$error && count($ranked) > 0)
                <form method="POST" action="{{ route('company.vacancies.ai-ranking.refresh', $vacancy) }}">
                    @csrf
                    <button type="submit" class="btn-secondary text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Regenerar analisis
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- ── ERROR STATE ────────────────────────────────────────────── --}}
        @if($error)
            <div class="card border-red-100 bg-red-50">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-800">No se pudo generar el analisis</p>
                        <p class="text-sm text-red-600 mt-1">{{ $error }}</p>
                        @if(str_contains($error, 'GROQ_API_KEY'))
                            <div class="mt-3 p-3 bg-white rounded-lg border border-red-200 text-xs font-mono text-slate-700">
                                Agrega a tu archivo .env:<br>
                                <span class="text-brand-600">GROQ_API_KEY=gsk_xxxxxxxxxxxxxxxxxxxx</span><br><br>
                                Obtén tu clave gratis en: <strong>console.groq.com</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- ── EMPTY STATE ─────────────────────────────────────────────── --}}
        @if(!$error && count($ranked) === 0)
            <div class="card py-14 text-center">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h3 class="font-semibold text-slate-600 text-lg">Sin candidatos evaluados</h3>
                <p class="text-slate-400 text-sm mt-2 max-w-sm mx-auto">
                    El analisis IA requiere candidatos con evaluacion de competencias completada y perfil visible.
                </p>
                @if($withoutReport > 0)
                    <p class="text-xs text-slate-400 mt-3">
                        {{ $withoutReport }} candidato(s) excluidos por no tener evaluacion.
                    </p>
                @endif
            </div>
        @endif

        {{-- ── RESULTADOS ───────────────────────────────────────────────── --}}
        @if(!$error && count($ranked) > 0)

            {{-- Meta badges --}}
            <div class="flex flex-wrap items-center gap-2">
                @if($cached)
                    <span class="badge badge-blue">Resultado en cache (24h)</span>
                @else
                    <span class="badge badge-green">Analisis recien generado</span>
                @endif
                <span class="text-xs text-slate-400">Modelo: {{ $model }}</span>
                @if($withoutReport > 0)
                    <span class="badge badge-yellow">{{ $withoutReport }} candidato(s) sin evaluacion excluidos</span>
                @endif
            </div>

            {{-- ── RESUMEN GENERAL ──────────────────────────────────────── --}}
            @if($summary)
                <div class="card border-brand-100 bg-brand-50/30">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-widest mb-2">Resumen del pool</p>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $summary }}</p>
                </div>
            @endif

            {{-- ── RECOMENDACIONES PARA LA VACANTE ─────────────────────── --}}
            @if(!empty($vacancyTips))
                <div class="card">
                    <p class="section-title">Recomendaciones para mejorar la vacante</p>
                    <ul class="space-y-2.5">
                        @foreach($vacancyTips as $i => $tip)
                            <li class="flex items-start gap-3">
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-brand-100 text-brand-700 text-xs font-bold flex items-center justify-center mt-0.5">
                                    {{ $i + 1 }}
                                </span>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $tip }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ── CONSEJO DE CONTRATACION ──────────────────────────────── --}}
            @if($hiringAdvice)
                <div class="card border-violet-100 bg-violet-50/30">
                    <p class="text-xs font-semibold text-violet-600 uppercase tracking-widest mb-2">Consejo estrategico de contratacion</p>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $hiringAdvice }}</p>
                </div>
            @endif

            {{-- ── RANKING DE CANDIDATOS ────────────────────────────────── --}}
            <div>
                <p class="section-title mb-4">Candidatos rankeados por compatibilidad</p>

                <div class="space-y-4">
                    @foreach($ranked as $index => $item)
                        @php
                            $profile  = $item['profile'];
                            $report   = $profile->latestReport;
                            $score    = $item['match_score'];
                            $rec      = $item['recommendation'];
                            $position = $index + 1;

                            $recLabel = match($rec) {
                                'highly_recommended' => 'Muy recomendado',
                                'consider'           => 'A considerar',
                                default              => 'No recomendado',
                            };
                            $recBadge = match($rec) {
                                'highly_recommended' => 'badge-green',
                                'consider'           => 'badge-yellow',
                                default              => 'badge-red',
                            };
                            $barColor = match(true) {
                                $score >= 80 => 'bg-emerald-500',
                                $score >= 60 => 'bg-blue-500',
                                $score >= 40 => 'bg-amber-500',
                                default      => 'bg-red-400',
                            };
                            $posRing = match($position) {
                                1 => 'bg-amber-400 text-white ring-amber-300',
                                2 => 'bg-slate-200 text-slate-700 ring-slate-200',
                                3 => 'bg-orange-300 text-white ring-orange-200',
                                default => 'bg-slate-100 text-slate-500 ring-slate-100',
                            };
                        @endphp

                        <div class="card relative overflow-hidden {{ $rec === 'not_recommended' ? 'opacity-60' : '' }}">
                            {{-- Borde lateral de color --}}
                            <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl
                                {{ $rec === 'highly_recommended' ? 'bg-emerald-400' : ($rec === 'consider' ? 'bg-amber-400' : 'bg-red-300') }}">
                            </div>

                            <div class="pl-4 space-y-4">

                                {{-- Cabecera --}}
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold ring-2 {{ $posRing }} shrink-0">
                                            {{ $position }}
                                        </div>
                                        <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-sm shrink-0">
                                            {{ strtoupper(substr($profile->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-slate-800">{{ $profile->user->name }}</h3>
                                            <p class="text-xs text-slate-500">
                                                {{ $profile->city }}{{ $profile->city && $profile->country ? ', ' : '' }}{{ $profile->country }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="badge {{ $recBadge }}">{{ $recLabel }}</span>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-slate-800 leading-none">
                                                {{ $score }}<span class="text-sm font-normal text-slate-400">%</span>
                                            </div>
                                            <div class="text-xs text-slate-400 mt-0.5">match IA</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Barra de compatibilidad --}}
                                <div>
                                    <div class="flex justify-between text-xs text-slate-500 mb-1">
                                        <span>Compatibilidad con el puesto</span>
                                        <span>Puntaje evaluacion: <strong>{{ round($report->overall_score) }}%</strong></span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-2 rounded-full {{ $barColor }}" style="width: {{ $score }}%"></div>
                                    </div>
                                </div>

                                {{-- Justificacion IA --}}
                                <div class="p-3.5 bg-slate-50 rounded-xl">
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Analisis IA</p>
                                    <p class="text-sm text-slate-700 leading-relaxed">{{ $item['justification'] }}</p>
                                </div>

                                {{-- Fortalezas / Preocupaciones --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @if(!empty($item['key_strengths_for_role']))
                                        <div>
                                            <p class="text-xs font-semibold text-emerald-600 mb-1.5">Fortalezas para este puesto</p>
                                            <ul class="space-y-1">
                                                @foreach($item['key_strengths_for_role'] as $s)
                                                    <li class="text-xs text-slate-600 flex items-start gap-1.5">
                                                        <span class="text-emerald-400 mt-0.5">+</span> {{ $s }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if(!empty($item['main_concerns']))
                                        <div>
                                            <p class="text-xs font-semibold text-amber-600 mb-1.5">Areas de atencion</p>
                                            <ul class="space-y-1">
                                                @foreach($item['main_concerns'] as $c)
                                                    <li class="text-xs text-slate-600 flex items-start gap-1.5">
                                                        <span class="text-amber-400 mt-0.5">-</span> {{ $c }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                {{-- Preguntas de entrevista --}}
                                @if(!empty($item['interview_questions']))
                                    <div class="p-3.5 bg-blue-50 rounded-xl border border-blue-100">
                                        <p class="text-xs font-semibold text-blue-600 mb-2">Preguntas sugeridas para la entrevista</p>
                                        <ol class="space-y-1.5 list-decimal list-inside">
                                            @foreach($item['interview_questions'] as $q)
                                                <li class="text-xs text-slate-700 leading-relaxed">{{ $q }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                @endif

                                {{-- Competencias --}}
                                @if($report->competency_scores)
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Competencias evaluadas</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($report->competency_scores as $comp => $compScore)
                                                @php
                                                    $cs = round($compScore);
                                                    $cc = $cs >= 70
                                                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                                        : ($cs >= 50
                                                            ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200'
                                                            : 'bg-red-50 text-red-700 ring-1 ring-red-200');
                                                @endphp
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $cc }}">
                                                    {{ ucfirst(str_replace('_', ' ', $comp)) }}: {{ $cs }}%
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Acciones --}}
                                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                                    <a href="{{ route('company.candidates.show', $profile) }}" class="btn-primary text-xs px-3 py-2">
                                        Ver perfil completo
                                    </a>
                                    @if($rec !== 'not_recommended')
                                        <button onclick="document.getElementById('save-{{ $profile->id }}').submit()"
                                                class="btn-secondary text-xs px-3 py-2">
                                            Guardar en vacante
                                        </button>
                                        <form id="save-{{ $profile->id }}"
                                              method="POST"
                                              action="{{ route('company.candidates.save', $profile) }}"
                                              class="hidden">
                                            @csrf
                                            <input type="hidden" name="vacancy_id" value="{{ $vacancy->id }}">
                                        </form>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
