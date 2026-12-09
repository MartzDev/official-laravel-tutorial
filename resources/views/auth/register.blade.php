<x-guest-layout title="Crear cuenta">
    <div class="rounded-radius border border-outline bg-surface-alt p-6 shadow-xs">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-on-surface-strong">Crear cuenta</h1>
            <p class="mt-1 text-sm text-on-surface/80">
                Regístrate para publicar chirps e interactuar con la comunidad.
            </p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4" x-data="{
                name: @js(old('name', '')),
                username: @js(old('username', '')),
                usernameEdited: @js(filled(old('username'))),
                suggestUsername() {
                    if (this.usernameEdited) return;
                    const clean = this.name
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .toLowerCase()
                        .replace(/[^a-z0-9._]+/g, '')
                        .slice(0, 31);
                    this.username = clean ? `@${clean}` : '';
                }
            }">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-sm font-medium text-on-surface-strong">
                    Nombre
                </label>
                <input id="name" name="name" type="text" x-model="name" x-on:input="suggestUsername()" required
                    autofocus autocomplete="name" placeholder="Alex Martinez"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('name')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="username" class="text-sm font-medium text-on-surface-strong">
                    Nombre de usuario
                </label>
                <input id="username" name="username" type="text" x-model="username"
                    x-on:input="usernameEdited = username.trim() !== ''" required autocomplete="username"
                    placeholder="@alexmartinez"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('username')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-sm font-medium text-on-surface-strong">
                    Correo electrónico
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    autocomplete="email" placeholder="alex@ejemplo.com"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('email')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-medium text-on-surface-strong">
                    Contraseña
                </label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                @error('password')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-sm font-medium text-on-surface-strong">
                    Confirmar contraseña
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    autocomplete="new-password" placeholder="Repite tu contraseña"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
            </div>

            <button type="submit"
                class="flex w-full items-center justify-center rounded-radius border border-primary bg-primary px-4 py-2 text-sm font-medium text-on-primary transition hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer">
                Crear cuenta
            </button>
        </form>

        <p class="mt-5 border-t border-outline pt-4 text-center text-sm text-on-surface">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}"
                class="font-medium text-on-surface-strong underline underline-offset-2 hover:opacity-80">
                Inicia sesión
            </a>
        </p>
    </div>
</x-guest-layout>
