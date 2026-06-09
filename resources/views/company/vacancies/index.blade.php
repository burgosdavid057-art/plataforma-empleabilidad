<x-app-layout>
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Mis Vacantes</h1>
                <p class="text-slate-500 text-sm mt-1">Gestiona tus publicaciones y activa el ranking IA por puesto.</p>
            </div>
            <a href="{{ route('company.vacancies.create') }}" class="btn-primary">
                + Nueva vacante
            </a>
        </div>

        {{-- List --}}
        <div class="space-y-3">
            @forelse($vacancies as $vacancy)
                <div class="card flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-semibold text-slate-800">{{ $vacancy->title }}</h3>
                            <span class="badge {{ $vacancy->status === 'open' ? 'badge-green' : 'badge-gray' }}">
                                {{ $vacancy->status === 'open' ? 'Abierta' : 'Cerrada' }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 mt-1">
                            {{ $vacancy->location }} · {{ ucfirst($vacancy->modality) }}
                            {{ $vacancy->salary_range ? '· ' . $vacancy->salary_range : '' }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">Publicada {{ $vacancy->created_at->diffForHumans() }}</p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 flex-wrap justify-end">
                        {{-- Postulantes --}}
                        <a href="{{ route('company.vacancies.applicants', $vacancy) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-50 text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors ring-1 ring-slate-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Postulantes
                        </a>

                        {{-- Ranking IA --}}
                        <a href="{{ route('company.vacancies.ai-ranking', $vacancy) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-violet-50 text-violet-700 text-xs font-semibold hover:bg-violet-100 transition-colors ring-1 ring-violet-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                            Ranking IA
                        </a>

                        <a href="{{ route('company.vacancies.edit', $vacancy) }}"
                           class="text-sm text-brand-600 hover:text-brand-700 font-medium">
                            Editar
                        </a>

                        <form method="POST" action="{{ route('company.vacancies.destroy', $vacancy) }}"
                              onsubmit="return confirm('¿Eliminar esta vacante?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card py-12 text-center">
                    <div class="text-4xl mb-3">📋</div>
                    <p class="text-slate-600 font-medium">No tienes vacantes publicadas todavía</p>
                    <p class="text-slate-400 text-sm mt-1">Crea tu primera vacante para empezar a recibir candidatos evaluados.</p>
                    <a href="{{ route('company.vacancies.create') }}" class="btn-primary mt-4 inline-flex">+ Nueva vacante</a>
                </div>
            @endforelse
        </div>

        {{ $vacancies->links() }}
    </div>
</x-app-layout>
