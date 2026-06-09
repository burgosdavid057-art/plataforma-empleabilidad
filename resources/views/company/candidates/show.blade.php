<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('company.candidates.index') }}"
                   class="text-slate-400 hover:text-slate-600 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">{{ $candidateProfile->user->name }}</h1>
                    <p class="text-sm text-slate-500">
                        {{ $candidateProfile->city }}{{ $candidateProfile->city && $candidateProfile->country ? ', ' : '' }}{{ $candidateProfile->country }}
                    </p>
                </div>
            </div>
            @if($latestReport)
                <div class="text-right shrink-0">
                    <div class="text-3xl font-bold {{ $latestReport->score_color === 'green' ? 'text-emerald-600' : ($latestReport->score_color === 'blue' ? 'text-blue-600' : ($latestReport->score_color === 'yellow' ? 'text-amber-500' : 'text-red-500')) }}">
                        {{ round($latestReport->overall_score) }}%
                    </div>
                    <div class="text-xs text-slate-500">{{ $latestReport->score_label }}</div>
                </div>
            @endif
        </div>

        {{-- Datos personales --}}
        <div class="card">
            <p class="section-title">Datos personales</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                @if($candidateProfile->city)
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Ciudad</p>
                        <p class="text-slate-700">{{ $candidateProfile->city }}</p>
                    </div>
                @endif
                @if($candidateProfile->country)
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Pais</p>
                        <p class="text-slate-700">{{ $candidateProfile->country }}</p>
                    </div>
                @endif
                @if($candidateProfile->linkedin_url)
                    <div class="col-span-2">
                        <p class="text-xs text-slate-400 font-medium mb-0.5">LinkedIn</p>
                        <a href="{{ $candidateProfile->linkedin_url }}" target="_blank"
                           class="text-brand-600 hover:text-brand-700 text-sm break-all">
                            {{ $candidateProfile->linkedin_url }}
                        </a>
                    </div>
                @endif
            </div>
            @if($candidateProfile->professional_summary)
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-xs text-slate-400 font-medium mb-1">Resumen profesional</p>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $candidateProfile->professional_summary }}</p>
                </div>
            @endif
        </div>

        {{-- Formacion academica --}}
        @if($candidateProfile->academicHistories->count())
            <div class="card">
                <p class="section-title">Formacion academica</p>
                <div class="space-y-4">
                    @foreach($candidateProfile->academicHistories->sortByDesc('start_date') as $edu)
                        <div class="flex gap-3">
                            <div class="w-1 bg-brand-300 rounded-full shrink-0"></div>
                            <div>
                                <p class="font-semibold text-sm text-slate-800">
                                    {{ $edu->degree }}{{ $edu->field_of_study ? ' — ' . $edu->field_of_study : '' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $edu->institution }}
                                    &middot;
                                    {{ $edu->start_date->format('Y') }} –
                                    {{ $edu->is_current ? 'Presente' : ($edu->end_date?->format('Y') ?? '-') }}
                                </p>
                                @if($edu->description)
                                    <p class="text-xs text-slate-600 mt-1">{{ $edu->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Experiencia laboral --}}
        @if($candidateProfile->workExperiences->count())
            <div class="card">
                <p class="section-title">Experiencia laboral</p>
                <div class="space-y-4">
                    @foreach($candidateProfile->workExperiences->sortByDesc('start_date') as $exp)
                        <div class="flex gap-3">
                            <div class="w-1 bg-slate-300 rounded-full shrink-0"></div>
                            <div>
                                <p class="font-semibold text-sm text-slate-800">
                                    {{ $exp->position }}
                                    <span class="font-normal text-slate-600">en {{ $exp->company_name }}</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $exp->city }}
                                    &middot;
                                    {{ $exp->start_date->format('M Y') }} –
                                    {{ $exp->is_current ? 'Presente' : ($exp->end_date?->format('M Y') ?? '-') }}
                                </p>
                                @if($exp->description)
                                    <p class="text-xs text-slate-600 mt-1">{{ Str::limit($exp->description, 200) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Reporte de competencias --}}
        @if($latestReport)
            <div class="card">
                <p class="section-title">Reporte de competencias</p>

                <div class="space-y-3 mb-5">
                    @foreach($latestReport->competency_scores ?? [] as $cat => $score)
                        @php
                            $score  = round($score);
                            $isStr  = in_array($cat, $latestReport->strengths ?? []);
                            $isImp  = in_array($cat, $latestReport->improvement_areas ?? []);
                            $bar    = $isStr ? 'bg-emerald-500' : ($isImp ? 'bg-red-400' : 'bg-blue-500');
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-slate-700 capitalize">{{ str_replace('_', ' ', $cat) }}</span>
                                    @if($isStr)  <span class="badge badge-green text-xs">Fortaleza</span> @endif
                                    @if($isImp)  <span class="badge badge-red text-xs">A mejorar</span>  @endif
                                </div>
                                <span class="text-sm font-bold text-slate-600">{{ $score }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="{{ $bar }} h-2 rounded-full" style="width:{{ $score }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Guardar en vacante --}}
            @php $openVacancies = auth()->user()->company->vacancies->where('status', 'open'); @endphp
            @if($openVacancies->count())
                <div class="card">
                    <p class="section-title">Guardar en vacante</p>
                    <form method="POST" action="{{ route('company.candidates.save', $candidateProfile) }}"
                          class="flex flex-wrap gap-3 items-end">
                        @csrf
                        <div class="flex-1 min-w-48">
                            <x-input-label value="Selecciona una vacante" />
                            <select name="vacancy_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:outline-none">
                                @foreach($openVacancies as $vac)
                                    <option value="{{ $vac->id }}">{{ $vac->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-primary-button type="submit">Guardar candidato</x-primary-button>
                    </form>
                </div>
            @endif
        @else
            <div class="card text-center py-8">
                <p class="text-slate-400 text-sm">Este candidato aun no tiene una evaluacion completada.</p>
            </div>
        @endif

    </div>
</x-app-layout>
