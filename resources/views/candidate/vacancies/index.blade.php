<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Vacantes disponibles</h1>
            <p class="text-slate-500 text-sm mt-1">Explora las oportunidades abiertas y postulate en segundos.</p>
        </div>

        {{-- Aviso si el perfil esta incompleto --}}
        @if($profile && $profile->completion_percentage < 80)
            <div class="card border-amber-100 bg-amber-50/50">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-amber-800">Tu perfil esta al {{ $profile->completion_percentage }}%</p>
                        <p class="text-xs text-amber-700 mt-0.5">
                            Completa tu perfil al 80% para poder postularte a las vacantes.
                            <a href="{{ route('candidate.profile.edit') }}" class="font-semibold underline">Completar ahora</a>
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Filtros --}}
        <form method="GET" class="card flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-40">
                <x-input-label value="Buscar" />
                <x-text-input name="search" :value="request('search')" placeholder="Cargo, empresa..." />
            </div>
            <div>
                <x-input-label value="Modalidad" />
                <select name="modality" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="">Todas</option>
                    @foreach(['remote' => 'Remoto', 'hybrid' => 'Hibrido', 'on-site' => 'Presencial'] as $v => $l)
                        <option value="{{ $v }}" {{ request('modality') === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label value="Ciudad" />
                <x-text-input name="location" :value="request('location')" placeholder="Medellin..." />
            </div>
            <x-primary-button type="submit">Buscar</x-primary-button>
            @if(request()->hasAny(['search','modality','location']))
                <a href="{{ route('candidate.vacancies.index') }}" class="btn-secondary text-sm">Limpiar</a>
            @endif
        </form>

        {{-- Lista de vacantes --}}
        <div class="space-y-3">
            @forelse($vacancies as $vacancy)
                @php $applied = in_array($vacancy->id, $appliedIds); @endphp
                <a href="{{ route('candidate.vacancies.show', $vacancy) }}"
                   class="card-hover block group">
                    <div class="flex items-start justify-between gap-4">
                        {{-- Info principal --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-semibold text-slate-800 group-hover:text-brand-600 transition-colors">
                                    {{ $vacancy->title }}
                                </h3>
                                @if($applied)
                                    <span class="badge badge-green text-xs">Postulado</span>
                                @endif
                            </div>
                            <p class="text-sm font-medium text-slate-600 mt-0.5">
                                {{ $vacancy->company->company_name }}
                            </p>
                            <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-500">
                                @if($vacancy->location)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $vacancy->location }}
                                    </span>
                                @endif
                                <span class="badge badge-blue text-xs">
                                    {{ match($vacancy->modality) { 'remote' => 'Remoto', 'hybrid' => 'Hibrido', 'on-site' => 'Presencial', default => $vacancy->modality } }}
                                </span>
                                @if($vacancy->salary_range)
                                    <span class="text-emerald-600 font-medium">{{ $vacancy->salary_range }}</span>
                                @endif
                                <span class="text-slate-400">{{ $vacancy->created_at->diffForHumans() }}</span>
                            </div>
                            @if($vacancy->description)
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $vacancy->description }}</p>
                            @endif
                        </div>

                        {{-- Flecha --}}
                        <svg class="w-5 h-5 text-slate-300 group-hover:text-brand-500 transition-colors shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @empty
                <div class="card py-12 text-center">
                    <svg class="w-10 h-10 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-slate-500 font-medium">No hay vacantes disponibles</p>
                    <p class="text-slate-400 text-sm mt-1">Intenta con otros filtros o vuelve pronto.</p>
                </div>
            @endforelse
        </div>

        {{ $vacancies->withQueryString()->links() }}
    </div>
</x-app-layout>
