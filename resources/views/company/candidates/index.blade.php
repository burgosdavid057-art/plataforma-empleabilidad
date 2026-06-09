<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Buscar Candidatos</h1>
            <p class="text-slate-500 text-sm mt-1">Candidatos con perfil visible y evaluacion completada.</p>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="card flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-36">
                <x-input-label value="Ciudad" />
                <x-text-input name="city" :value="request('city')" placeholder="Medellin..." />
            </div>
            <div>
                <x-input-label value="Puntaje minimo" />
                <x-text-input type="number" name="min_score" class="w-28" :value="request('min_score')" min="0" max="100" placeholder="70" />
            </div>
            <div>
                <x-input-label value="Competencia destacada" />
                <select name="competency" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:outline-none">
                    <option value="">Todas</option>
                    @foreach(array_keys(config('evaluation.weights')) as $comp)
                        <option value="{{ $comp }}" {{ request('competency') === $comp ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $comp)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-primary-button type="submit">Filtrar</x-primary-button>
            @if(request()->hasAny(['city','min_score','competency']))
                <a href="{{ route('company.candidates.index') }}" class="btn-secondary text-sm">Limpiar</a>
            @endif
        </form>

        {{-- Grid de candidatos --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($candidates as $candidate)
                @php $report = $candidate->latestReport; @endphp
                <a href="{{ route('company.candidates.show', $candidate) }}" class="card-hover block group">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-100 flex items-center justify-center text-brand-700 font-bold text-sm shrink-0">
                            {{ strtoupper(substr($candidate->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-800 group-hover:text-brand-600 transition-colors truncate">
                                {{ $candidate->user->name }}
                            </h3>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $candidate->city }}{{ $candidate->city && $candidate->country ? ', ' : '' }}{{ $candidate->country }}
                            </p>
                        </div>
                    </div>

                    @if($report)
                        @php
                            $s = round($report->overall_score);
                            $barColor = $s >= 70 ? 'bg-emerald-500' : ($s >= 50 ? 'bg-amber-400' : 'bg-red-400');
                        @endphp
                        <div class="flex items-center gap-2 mt-2">
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $s }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-slate-700 shrink-0">{{ $s }}%</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">{{ $report->score_label }}</p>
                    @else
                        <p class="text-xs text-slate-400 mt-2 italic">Sin evaluacion completada</p>
                    @endif
                </a>
            @empty
                <div class="col-span-3 card py-12 text-center">
                    <svg class="w-10 h-10 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-slate-500 font-medium">No hay candidatos con estos filtros</p>
                    <p class="text-slate-400 text-sm mt-1">Prueba ajustando el puntaje minimo o la ciudad.</p>
                </div>
            @endforelse
        </div>

        {{ $candidates->withQueryString()->links() }}
    </div>
</x-app-layout>
