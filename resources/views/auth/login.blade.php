<x-guest-layout title="Iniciar sesión">
    <div class="rounded-radius border border-outline bg-surface-alt p-6 shadow-xs">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-on-surface-strong">Iniciar sesión</h1>
            <p class="mt-1 text-sm text-on-surface/80">
                Ingresa con tu cuenta para publicar y administrar tus chirps.
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-sm font-medium text-on-surface-strong">
                    Correo electrónico
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" placeholder="tu@correo.com"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('email')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-medium text-on-surface-strong">
                    Contraseña
                </label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('password')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-on-surface cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                    class="size-4 rounded border-outline accent-primary" />
                <span>Recordar sesión</span>
            </label>

            <button type="submit"
                class="flex w-full items-center justify-center rounded-radius border border-primary bg-primary px-4 py-2 text-sm font-medium text-on-primary transition hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer">
                Iniciar sesión
            </button>
        </form>

        <p class="mt-5 border-t border-outline pt-4 text-center text-sm text-on-surface">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}"
                class="font-medium text-on-surface-strong underline underline-offset-2 hover:opacity-80">
                Regístrate
            </a>
        </p>
    </div>
</x-guest-layout>
