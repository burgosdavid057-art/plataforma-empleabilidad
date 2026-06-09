<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@isset($title){{ $title }} — @endisset{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-surface">

<div class="min-h-screen flex flex-col">

    {{-- Topbar --}}
    <header class="bg-dark border-b border-white/10 sticky top-0 z-50" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo + nav --}}
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-tight shrink-0">
                        <span class="text-brand-400">Emplea</span><span class="text-white">bilidad</span>
                    </a>

                    {{-- Desktop nav --}}
                    <nav class="hidden md:flex items-center gap-1">
                        @auth
                            @if(auth()->user()->isCandidate())
                                @php
                                    $navItems = [
                                        ['route' => 'candidate.profile.edit',    'pattern' => 'candidate.profile.*',   'label' => 'Mi Perfil'],
                                        ['route' => 'candidate.vacancies.index', 'pattern' => 'candidate.vacancies.*', 'label' => 'Vacantes'],
                                        ['route' => 'candidate.evaluation.index','pattern' => 'candidate.evaluation.*','label' => 'Evaluacion'],
                                    ];
                                @endphp
                            @elseif(auth()->user()->isCompany())
                                @php
                                    $navItems = [
                                        ['route' => 'company.vacancies.index',  'pattern' => 'company.vacancies.*',  'label' => 'Vacantes'],
                                        ['route' => 'company.candidates.index', 'pattern' => 'company.candidates.*', 'label' => 'Candidatos'],
                                    ];
                                @endphp
                            @elseif(auth()->user()->isAdmin())
                                @php
                                    $navItems = [
                                        ['route' => 'admin.dashboard',          'pattern' => 'admin.dashboard',      'label' => 'Dashboard'],
                                        ['route' => 'admin.evaluations.index',  'pattern' => 'admin.evaluations.*',  'label' => 'Evaluaciones'],
                                        ['route' => 'admin.users.index',        'pattern' => 'admin.users.*',        'label' => 'Usuarios'],
                                    ];
                                @endphp
                            @else
                                @php $navItems = []; @endphp
                            @endif

                            @foreach($navItems as $item)
                                <a href="{{ route($item['route']) }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                                          {{ request()->routeIs($item['pattern'])
                                             ? 'bg-white/10 text-white'
                                             : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        @endauth
                    </nav>
                </div>

                {{-- User menu --}}
                <div class="flex items-center gap-3">
                    @auth
                        {{-- Role badge --}}
                        <span class="hidden sm:inline-flex text-xs px-2.5 py-1 rounded-full font-semibold
                            {{ auth()->user()->isAdmin()     ? 'bg-violet-500/20 text-violet-300' :
                               (auth()->user()->isCompany()  ? 'bg-blue-500/20 text-blue-300'    :
                                                               'bg-emerald-500/20 text-emerald-300') }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>

                        {{-- Avatar dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center gap-2 pl-1 pr-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/15 transition-all duration-150">
                                <div class="w-7 h-7 rounded-lg bg-brand-500 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-white text-sm font-medium hidden sm:block max-w-32 truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>

                            <div x-show="open" @click.outside="open = false" x-transition
                                class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 mb-1">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                @if(auth()->user()->isCandidate())
                                    <a href="{{ route('candidate.profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Mi Perfil
                                    </a>
                                @elseif(auth()->user()->isCompany())
                                    <a href="{{ route('company.profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Perfil Empresa
                                    </a>
                                @endif

                                <div class="border-t border-slate-100 mt-1 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Mobile hamburger --}}
                        <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path :class="{'hidden': mobileOpen}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': !mobileOpen}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" class="md:hidden border-t border-white/10 px-4 py-3 space-y-1">
            @auth
                @foreach($navItems ?? [] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-2 rounded-lg text-sm font-medium
                              {{ request()->routeIs($item['pattern']) ? 'bg-white/10 text-white' : 'text-slate-400 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            @endauth
        </div>
    </header>

    {{-- Flash messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Page header --}}
    @isset($header)
        <div class="bg-white border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{-- Main content --}}
    <main class="flex-1 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-100 py-4 text-center text-xs text-slate-400">
        © {{ date('Y') }} Plataforma de Empleabilidad
    </footer>
</div>

</body>
</html>
