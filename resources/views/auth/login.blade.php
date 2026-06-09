<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Bienvenido de vuelta</h2>
        <p class="text-sm text-slate-500 mt-1">Ingresa con tus credenciales</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="tu@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                <span class="text-sm text-slate-600">Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-brand-600 hover:text-brand-700 font-medium">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center mt-2">
            Iniciar sesión
        </x-primary-button>

        <p class="text-center text-sm text-slate-500 pt-2">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-brand-600 hover:text-brand-700 font-semibold">Regístrate</a>
        </p>
    </form>
</x-guest-layout>
