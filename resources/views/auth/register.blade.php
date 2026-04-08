<x-guest-layout>
    <div class="mb-6">
        <p class="auth-eyebrow">Cuenta nueva</p>
        <h1 class="auth-title">Crea tu cuenta</h1>
        <p class="auth-subtitle">Empieza a gestionar inventario con acceso completo al sistema.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label class="auth-label" for="name" :value="__('Nombre completo')" />
            <x-text-input
                id="name"
                class="auth-input mt-1"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Ej: Andres Felipe"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label class="auth-label" for="email" :value="__('Correo electronico')" />
            <x-text-input
                id="email"
                class="auth-input mt-1"
                type="email"
                name="email"
                :value="old('email')"
                required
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
                autocomplete="new-password"
                placeholder="Minimo 8 caracteres"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label class="auth-label" for="password_confirmation" :value="__('Confirmar contrasena')" />

            <x-text-input
                id="password_confirmation"
                class="auth-input mt-1"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repite tu contrasena"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button class="auth-submit" type="submit">{{ __('Crear cuenta') }}</button>

        <p class="text-center text-sm text-slate-500 pt-1">
            Ya tienes cuenta?
            <a class="auth-link" href="{{ route('login') }}">Inicia sesion</a>
        </p>
    </form>
</x-guest-layout>
