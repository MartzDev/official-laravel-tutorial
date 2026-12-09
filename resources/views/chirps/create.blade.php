<x-layout>
    <x-slot:title>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-on-surface-strong">Nuevo Chirp</h1>
                <p class="mt-0.5 text-sm text-on-surface/80">
                    Publicando como
                    <span class="font-medium text-on-surface-strong">{{ auth()->user()->name }}</span>
                    ({{ auth()->user()->username }})
                </p>
            </div>

            <a href="{{ route('chirps.index') }}"
                class="inline-flex items-center gap-1.5 rounded-radius border border-outline bg-surface px-3 py-2 text-sm font-medium text-on-surface transition hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <x-lucide-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                <span>Volver</span>
            </a>
        </div>
    </x-slot:title>

    <div class="mx-auto max-w-2xl rounded-radius border border-outline bg-surface p-6">
        <form method="POST" action="{{ route('chirps.store') }}" class="space-y-5"
            x-data="{ message: @js(old('message', '')) }">
            @csrf

            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <label for="message" class="text-sm font-medium text-on-surface-strong">
                        Mensaje
                    </label>
                    <span class="text-xs tabular-nums"
                        x-bind:class="message.length > 255 ? 'text-danger font-medium' : 'text-on-surface/75'"
                        x-text="`${message.length} / 255`"></span>
                </div>

                <textarea id="message" name="message" rows="4" maxlength="255" required autofocus x-model="message"
                    placeholder="¿Qué estás pensando?"
                    class="w-full rounded-radius border border-outline bg-surface px-3 py-2 text-sm text-on-surface-strong placeholder:text-on-surface/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"></textarea>

                @error('message')
                    <p class="text-xs font-medium text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-outline pt-4">
                <a href="{{ route('chirps.index') }}"
                    class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface px-4 py-2 text-sm font-medium text-on-surface transition hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Cancelar
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-radius border border-primary bg-primary px-4 py-2 text-sm font-medium text-on-primary transition hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer">
                    <x-lucide-check class="size-4 shrink-0" aria-hidden="true" />
                    <span>Publicar Chirp</span>
                </button>
            </div>
        </form>
    </div>
</x-layout>
