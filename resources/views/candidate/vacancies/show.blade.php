<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Volver --}}
        <a href="{{ route('candidate.vacancies.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a vacantes
        </a>

        {{-- Cabecera de la vacante --}}
        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">{{ $vacancy->title }}</h1>
                    <p class="text-lg text-slate-600 mt-1 font-medium">{{ $vacancy->company->company_name }}</p>

                    <div class="flex flex-wrap items-center gap-3 mt-3 text-sm text-slate-500">
                        @if($vacancy->location)
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $vacancy->location }}
                            </span>
                        @endif
                        <span class="badge badge-blue">
                            {{ match($vacancy->modality) { 'remote' => 'Remoto', 'hybrid' => 'Hibrido', 'on-site' => 'Presencial', default => $vacancy->modality } }}
                        </span>
                        @if($vacancy->salary_range)
                            <span class="text-emerald-600 font-semibold">{{ $vacancy->salary_range }}</span>
                        @endif
                        <span class="text-slate-400 text-xs">Publicada {{ $vacancy->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Descripcion --}}
        @if($vacancy->description)
            <div class="card">
                <p class="section-title">Descripcion del cargo</p>
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $vacancy->description }}</p>
            </div>
        @endif

        {{-- Requisitos --}}
        @if($vacancy->requirements)
            <div class="card">
                <p class="section-title">Requisitos</p>
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $vacancy->requirements }}</p>
            </div>
        @endif

        {{-- Formulario de postulacion --}}
        <div class="card" id="apply">
            <p class="section-title">Postulacion</p>

            @if($hasApplied)
                <div class="flex items-center gap-3 p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-emerald-800">Ya te postulaste a esta vacante</p>
                        <p class="text-xs text-emerald-700 mt-0.5">La empresa recibio tu perfil y reporte de competencias. Espera respuesta.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('candidate.vacancies.withdraw', $vacancy) }}"
                      class="mt-3"
                      onsubmit="return confirm('Retirar tu postulacion de esta vacante?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium transition-colors">
                        Retirar postulacion
                    </button>
                </form>

            @elseif($profile && $profile->completion_percentage >= 80)
                <p class="text-sm text-slate-600 mb-4">
                    Tu perfil y reporte de competencias seran enviados a la empresa junto con tu postulacion.
                </p>

                <form method="POST" action="{{ route('candidate.vacancies.apply', $vacancy) }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="cover_letter" value="Carta de presentacion (opcional)" />
                        <textarea id="cover_letter" name="cover_letter" rows="5"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-all resize-none"
                            placeholder="Cuéntale a la empresa por qué eres el candidato ideal para este cargo. Puedes mencionar experiencias relevantes, motivacion y expectativas...">{{ old('cover_letter') }}</textarea>
                        <p class="text-xs text-slate-400 mt-1">Maximo 2000 caracteres.</p>
                        <x-input-error :messages="$errors->get('cover_letter')" />
                    </div>

                    <x-primary-button type="submit" class="w-full justify-center">
                        Enviar postulacion
                    </x-primary-button>
                </form>

            @elseif($profile && $profile->completion_percentage < 80)
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200">
                    <p class="text-sm font-semibold text-amber-800">Perfil incompleto ({{ $profile->completion_percentage }}%)</p>
                    <p class="text-xs text-amber-700 mt-1">Necesitas completar tu perfil al 80% para postularte.</p>
                    <a href="{{ route('candidate.profile.edit') }}" class="btn-primary mt-3 text-sm inline-flex">
                        Completar perfil
                    </a>
                </div>
            @else
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-sm text-slate-600">Crea tu perfil de candidato para poder postularte.</p>
                    <a href="{{ route('candidate.profile.edit') }}" class="btn-primary mt-3 text-sm inline-flex">
                        Crear perfil
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
