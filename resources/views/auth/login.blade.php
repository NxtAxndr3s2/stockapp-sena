<x-guest-layout>
    <div class="mb-6">
        <p class="auth-eyebrow">Acceso seguro</p>
        <h1 class="auth-title">Bienvenido otra vez</h1>
        <p class="auth-subtitle">Inicia sesion para administrar productos, movimientos y reportes.</p>
    </div>

    <x-auth-session-status class="mb-4 text-sm text-emerald-600 font-semibold" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label class="auth-label" for="email" :value="__('Correo electronico')" />
            <x-text-input
                id="email"
                class="auth-input mt-1"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="tu_correo@ejemplo.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label class="auth-label" for="password" :value="__('Contrasena')" />

            <x-text-input
                id="password"
                class="auth-input mt-1"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="********"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="auth-remember inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Recordarme') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    {{ __('Olvidaste tu contrasena?') }}
                </a>
            @endif
        </div>

        <button class="auth-submit" type="submit">{{ __('Iniciar sesion') }}</button>

        <div class="auth-divider"><span>o continuar con</span></div>

        <button type="button" class="auth-social">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google">
            <span>Continuar con Google</span>
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-500 pt-1">
                No tienes cuenta?
                <a class="auth-link" href="{{ route('register') }}">Crear cuenta</a>
            </p>
        @endif
    </form>
</x-guest-layout>
