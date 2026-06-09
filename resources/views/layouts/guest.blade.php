<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

<div class="min-h-screen flex">

    {{-- Panel izquierdo — branding --}}
    <div class="hidden lg:flex lg:w-1/2 bg-dark flex-col justify-between p-12 relative overflow-hidden">
        {{-- Fondo decorativo --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-600 rounded-full opacity-20 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-brand-400 rounded-full opacity-10 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/3 w-64 h-64 bg-violet-500 rounded-full opacity-10 blur-3xl"></div>
        </div>

        {{-- Logo --}}
        <div class="relative z-10">
            <span class="text-white font-bold text-2xl tracking-tight">
                <span class="text-brand-400">Emplea</span>bilidad
            </span>
        </div>

        {{-- Copy central --}}
        <div class="relative z-10 space-y-6">
            <h1 class="text-4xl font-bold text-white leading-tight">
                Conectamos talento<br>con oportunidades.
            </h1>
            <p class="text-slate-400 text-lg leading-relaxed">
                Más que una bolsa de empleo — evaluamos tus competencias
                y te presentamos a las empresas con un reporte completo de tu potencial.
            </p>

            {{-- Features --}}
            <div class="space-y-3 pt-2">
                @foreach([
                    ['🎯', 'Evaluación de competencias profesionales'],
                    ['📊', 'Reporte detallado con áreas de mejora'],
                    ['🚀', 'Visibilidad ante empresas verificadas'],
                ] as [$icon, $text])
                    <div class="flex items-center gap-3">
                        <span class="text-lg">{{ $icon }}</span>
                        <span class="text-slate-300 text-sm">{{ $text }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Footer --}}
        <p class="relative z-10 text-slate-600 text-xs">
            © {{ date('Y') }} Plataforma de Empleabilidad
        </p>
    </div>

    {{-- Panel derecho — formulario --}}
    <div class="flex-1 flex flex-col justify-center items-center px-6 py-12 bg-surface">
        <div class="w-full max-w-md">

            {{-- Logo móvil --}}
            <div class="lg:hidden text-center mb-8">
                <span class="text-dark font-bold text-2xl tracking-tight">
                    <span class="text-brand-600">Emplea</span>bilidad
                </span>
            </div>

            {{ $slot }}
        </div>
    </div>

</div>

</body>
</html>
