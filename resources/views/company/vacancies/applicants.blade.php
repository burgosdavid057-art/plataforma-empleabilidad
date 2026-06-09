<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('company.vacancies.index') }}"
               class="text-slate-400 hover:text-slate-600 transition-colors p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-800">Postulantes</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Vacante: <span class="font-semibold text-slate-700">{{ $vacancy->title }}</span>
                    &nbsp;&middot;&nbsp;
                    <span class="badge {{ $vacancy->status === 'open' ? 'badge-green' : 'badge-gray' }}">
                        {{ $vacancy->status === 'open' ? 'Abierta' : 'Cerrada' }}
                    </span>
                </p>
            </div>
        </div>

        {{-- Acciones rapidas --}}
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('company.vacancies.ai-ranking', $vacancy) }}" class="btn-secondary text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Ranking IA
            </a>
            <a href="{{ route('company.candidates.index') }}" class="btn-secondary text-sm">
                Ver todos los candidatos
            </a>
        </div>

        {{-- Lista de postulantes --}}
        @forelse($vacancy->applicants as $candidate)
            @php
                $report  = $candidate->latestReport;
                $pivot   = $candidate->pivot;
                $statusConfig = match($pivot->status) {
                    'contacted' => ['label' => 'Contactado',    'badge' => 'badge-blue'],
                    'rejected'  => ['label' => 'Rechazado',     'badge' => 'badge-red'],
                    'saved'     => ['label' => 'Guardado',      'badge' => 'badge-yellow'],
                    default     => ['label' => 'Nuevo',         'badge' => 'badge-green'],
                };
            @endphp

            <div class="card space-y-4">
                {{-- Cabecera candidato --}}
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-bold text-slate-600">
                            {{ strtoupper(substr($candidate->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800">{{ $candidate->user->name }}</h3>
                            <p class="text-xs text-slate-500">
                                {{ $candidate->city }}{{ $candidate->city && $candidate->country ? ', ' : '' }}{{ $candidate->country }}
                                &nbsp;&middot;&nbsp; Postulo {{ \Carbon\Carbon::parse($pivot->applied_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="badge {{ $statusConfig['badge'] }}">{{ $statusConfig['label'] }}</span>
                        @if($report)
                            <span class="text-lg font-bold text-slate-800">{{ round($report->overall_score) }}<span class="text-xs font-normal text-slate-400">%</span></span>
                        @endif
                    </div>
                </div>

                {{-- Barra de puntaje --}}
                @if($report)
                    <div>
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Puntaje de evaluacion</span>
                            <span>{{ $report->score_label }}</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-2 rounded-full {{ $report->overall_score >= 70 ? 'bg-emerald-500' : ($report->overall_score >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
                                 style="width: {{ $report->overall_score }}%"></div>
                        </div>
                    </div>
                @endif

                {{-- Carta de presentacion --}}
                @if($pivot->cover_letter)
                    <div class="p-3.5 bg-slate-50 rounded-xl">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Carta de presentacion</p>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $pivot->cover_letter }}</p>
                    </div>
                @endif

                {{-- Cambiar estado --}}
                <form method="POST"
                      action="{{ route('company.vacancies.applicants.status', [$vacancy, $candidate->id]) }}"
                      class="flex flex-wrap items-end gap-3 pt-3 border-t border-slate-100">
                    @csrf @method('PATCH')

                    <div class="flex-1 min-w-48">
                        <x-input-label value="Notas internas" />
                        <x-text-input name="notes" :value="$pivot->notes" placeholder="Agregar nota..." />
                    </div>

                    <div>
                        <x-input-label value="Estado" />
                        <select name="status" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:outline-none">
                            <option value="contacted" {{ $pivot->status === 'contacted' ? 'selected' : '' }}>Contactar</option>
                            <option value="saved"     {{ $pivot->status === 'saved'     ? 'selected' : '' }}>Guardar</option>
                            <option value="rejected"  {{ $pivot->status === 'rejected'  ? 'selected' : '' }}>Rechazar</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button type="submit" class="text-sm">Guardar</x-primary-button>
                        <a href="{{ route('company.candidates.show', $candidate) }}" class="btn-secondary text-sm">
                            Ver perfil
                        </a>
                    </div>
                </form>
            </div>

        @empty
            <div class="card py-12 text-center">
                <svg class="w-10 h-10 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-slate-500 font-medium">Ningún candidato se ha postulado aun</p>
                <p class="text-slate-400 text-sm mt-1">Cuando los candidatos se postulen aparecerán aqui.</p>
            </div>
        @endforelse

    </div>
</x-app-layout>
