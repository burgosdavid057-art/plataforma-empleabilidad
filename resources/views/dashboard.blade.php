<x-app-layout>
    @php
        $user = auth()->user();
    @endphp

    @if($user->isCandidate())
        @php $profile = $user->candidateProfile; @endphp
        <div class="space-y-6">
            {{-- Bienvenida --}}
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">¡Hola, {{ explode(' ', $user->name)[0] }}! 👋</h1>
                    <p class="text-slate-500 mt-1">Aquí tienes un resumen de tu proceso en la plataforma.</p>
                </div>
                <a href="{{ route('candidate.profile.edit') }}" class="btn-secondary text-sm">Editar perfil</a>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="stat-card">
                    <div class="text-2xl">{{ $profile?->completion_percentage ?? 0 }}%</div>
                    <div class="stat-label">Perfil completado</div>
                    <div class="mt-3 h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-2 rounded-full {{ ($profile?->completion_percentage ?? 0) >= 80 ? 'bg-emerald-500' : 'bg-amber-400' }}"
                             style="width: {{ $profile?->completion_percentage ?? 0 }}%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="text-2xl">{{ $profile?->candidateEvaluations()->where('status','completed')->count() ?? 0 }}</div>
                    <div class="stat-label">Evaluaciones completadas</div>
                </div>
                <div class="stat-card">
                    <div class="text-2xl">{{ $profile?->latestReport?->overall_score ? round($profile->latestReport->overall_score) . '%' : '—' }}</div>
                    <div class="stat-label">Puntaje más reciente</div>
                </div>
            </div>

            {{-- Acciones rápidas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="card">
                    <h3 class="font-semibold text-slate-800 mb-2">Completa tu perfil</h3>
                    <p class="text-sm text-slate-500 mb-4">Un perfil completo (≥ 80%) te permite acceder a la evaluación de competencias.</p>
                    @if(($profile?->completion_percentage ?? 0) < 80)
                        <div class="flex items-center gap-2 mb-4">
                            <span class="badge badge-yellow">Incompleto</span>
                            <span class="text-xs text-slate-500">Necesitas al menos 80%</span>
                        </div>
                    @else
                        <span class="badge badge-green mb-4">Listo para evaluar</span>
                    @endif
                    <a href="{{ route('candidate.profile.edit') }}" class="btn-primary text-sm">Completar perfil</a>
                </div>

                <div class="card">
                    <h3 class="font-semibold text-slate-800 mb-2">Evaluación de competencias</h3>
                    <p class="text-sm text-slate-500 mb-4">Demuestra tus habilidades y obtén un reporte detallado para las empresas.</p>
                    @if(($profile?->completion_percentage ?? 0) >= 80)
                        <a href="{{ route('candidate.evaluation.index') }}" class="btn-primary text-sm">Ir a evaluación</a>
                    @else
                        <button disabled class="btn-primary text-sm opacity-50 cursor-not-allowed">Completa tu perfil primero</button>
                    @endif
                </div>
            </div>
        </div>

    @elseif($user->isCompany())
        @php $company = $user->company; @endphp
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Panel de Empresa</h1>
                <p class="text-slate-500 mt-1">Gestiona tus vacantes y encuentra candidatos evaluados.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="stat-card">
                    <div class="text-2xl">{{ $company?->vacancies()->count() ?? 0 }}</div>
                    <div class="stat-label">Vacantes publicadas</div>
                </div>
                <div class="stat-card">
                    <div class="text-2xl">{{ $company?->vacancies()->where('status','open')->count() ?? 0 }}</div>
                    <div class="stat-label">Vacantes activas</div>
                </div>
                <div class="stat-card">
                    <div class="text-2xl">{{ \App\Models\CandidateProfile::where('is_visible_to_companies', true)->count() }}</div>
                    <div class="stat-label">Candidatos disponibles</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="card">
                    <h3 class="font-semibold text-slate-800 mb-2">Publicar vacante</h3>
                    <p class="text-sm text-slate-500 mb-4">Describe el puesto y llega a candidatos pre-evaluados.</p>
                    <a href="{{ route('company.vacancies.create') }}" class="btn-primary text-sm">Nueva vacante</a>
                </div>
                <div class="card">
                    <h3 class="font-semibold text-slate-800 mb-2">Buscar candidatos</h3>
                    <p class="text-sm text-slate-500 mb-4">Filtra por ciudad, puntaje mínimo y competencias.</p>
                    <a href="{{ route('company.candidates.index') }}" class="btn-primary text-sm">Ver candidatos</a>
                </div>
            </div>
        </div>

    @elseif($user->isAdmin())
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Panel de Administración</h1>
                <p class="text-slate-500 mt-1">Visión general de la plataforma.</p>
            </div>

            @php
                $totalUsers     = \App\Models\User::count();
                $totalCandidates= \App\Models\User::where('role','candidate')->count();
                $totalCompanies = \App\Models\User::where('role','company')->count();
                $totalReports   = \App\Models\Report::count();
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="stat-card"><div class="stat-value">{{ $totalUsers }}</div><div class="stat-label">Usuarios totales</div></div>
                <div class="stat-card"><div class="stat-value">{{ $totalCandidates }}</div><div class="stat-label">Candidatos</div></div>
                <div class="stat-card"><div class="stat-value">{{ $totalCompanies }}</div><div class="stat-label">Empresas</div></div>
                <div class="stat-card"><div class="stat-value">{{ $totalReports }}</div><div class="stat-label">Reportes generados</div></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.evaluations.index') }}" class="card-hover block">
                    <div class="text-2xl mb-2">📋</div>
                    <h3 class="font-semibold text-slate-800">Evaluaciones</h3>
                    <p class="text-sm text-slate-500 mt-1">Crear y editar evaluaciones de competencias.</p>
                </a>
                <a href="{{ route('admin.users.index') }}" class="card-hover block">
                    <div class="text-2xl mb-2">👥</div>
                    <h3 class="font-semibold text-slate-800">Usuarios</h3>
                    <p class="text-sm text-slate-500 mt-1">Gestionar roles y estado de cuentas.</p>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="card-hover block">
                    <div class="text-2xl mb-2">📊</div>
                    <h3 class="font-semibold text-slate-800">Estadísticas</h3>
                    <p class="text-sm text-slate-500 mt-1">Métricas y reportes de la plataforma.</p>
                </a>
            </div>
        </div>
    @endif
</x-app-layout>
