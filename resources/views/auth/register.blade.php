<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Crear cuenta</h2>
        <p class="text-sm text-slate-500 mt-1">Únete a la plataforma de empleabilidad</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus placeholder="Juan Pérez" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required placeholder="tu@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label value="Registro como" />
            <div class="mt-2 grid grid-cols-2 gap-3">
                <label class="relative cursor-pointer">
                    <input type="radio" name="role" value="candidate" class="peer sr-only"
                        {{ old('role', 'candidate') === 'candidate' ? 'checked' : '' }}>
                    <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700
                                peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700
                                hover:border-slate-300 transition-all">
                        <span class="text-lg">👤</span>
                        Candidato
                    </div>
                </label>
                <label class="relative cursor-pointer">
                    <input type="radio" name="role" value="company" class="peer sr-only"
                        {{ old('role') === 'company' ? 'checked' : '' }}>
                    <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700
                                peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700
                                hover:border-slate-300 transition-all">
                        <span class="text-lg">🏢</span>
                        Empresa
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </div>

        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" type="password" name="password" required placeholder="Mínimo 8 caracteres" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repite tu contraseña" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full justify-center mt-2">
            Crear cuenta
        </x-primary-button>

        <p class="text-center text-sm text-slate-500 pt-2">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-brand-600 hover:text-brand-700 font-semibold">Iniciar sesión</a>
        </p>
    </form>
</x-guest-layout>
