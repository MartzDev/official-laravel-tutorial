<x-layout>
    <x-slot:title>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-on-surface-strong">Detalle del Chirp</h1>
                <p class="mt-0.5 text-sm text-on-surface/80">
                    Publicado {{ $chirp->created_at->diffForHumans() }}
                </p>
            </div>

            <a href="{{ route('chirps.index') }}"
                class="inline-flex items-center gap-1.5 rounded-radius border border-outline bg-surface px-3 py-2 text-sm font-medium text-on-surface transition hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <x-lucide-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                <span>Volver</span>
            </a>
        </div>
    </x-slot:title>

    <article class="mx-auto max-w-2xl rounded-radius border border-outline bg-surface p-6">
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-outline pb-4">
            <div class="flex items-center gap-3">
                <img class="size-12 shrink-0 rounded-full object-cover"
                    src="https://penguinui.s3.amazonaws.com/component-assets/avatar-8.webp" alt="" />
                <div class="flex flex-col">
                    <span class="font-semibold text-on-surface-strong">{{ $chirp->user?->name ?? 'Anónimo' }}</span>
                    <span class="text-xs text-on-surface/75">{{ $chirp->user?->username ?? '@anonimo' }}</span>
                </div>
            </div>

            @if ($chirp->user?->created_at)
                <span class="text-xs text-on-surface/75">
                    Miembro desde {{ $chirp->user->created_at->format('M d, Y') }}
                </span>
            @endif
        </header>

        <div class="py-6">
            <p class="whitespace-pre-line text-base leading-relaxed text-on-surface-strong">
                {{ $chirp->message }}
            </p>
        </div>

        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-outline pt-4">
            <div class="flex items-center gap-3">
                @auth
                    <form method="POST" action="{{ route('chirps.like', $chirp) }}">
                        @csrf
                        <button type="submit"
                            aria-pressed="{{ $chirp->liked_by_user ? 'true' : 'false' }}"
                            title="{{ $chirp->liked_by_user ? 'Quitar like' : 'Like' }}"
                            @class([
                                'inline-flex items-center gap-1.5 rounded-radius border px-3 py-1.5 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer',
                                'border-danger/40 bg-danger/10 text-danger hover:bg-danger/20' => $chirp->liked_by_user,
                                'border-outline bg-surface text-on-surface hover:border-danger/40 hover:bg-danger/10 hover:text-danger' => ! $chirp->liked_by_user,
                            ])>
                            <x-lucide-heart @class(['size-4 shrink-0', 'fill-current' => $chirp->liked_by_user])
                                aria-hidden="true" />
                            <span class="tabular-nums">{{ $chirp->likes }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" title="Inicia sesión para dar like"
                        class="inline-flex items-center gap-1.5 rounded-radius border border-outline bg-surface px-3 py-1.5 text-sm font-medium text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <x-lucide-heart class="size-4 shrink-0" aria-hidden="true" />
                        <span class="tabular-nums">{{ $chirp->likes }}</span>
                    </a>
                @endauth

                <span class="text-xs text-on-surface/75">
                    {{ $chirp->created_at->format('d/m/Y H:i') }}
                    @if ($chirp->updated_at->gt($chirp->created_at))
                        · Editado {{ $chirp->updated_at->diffForHumans() }}
                    @endif
                </span>
            </div>

            <div class="flex items-center gap-2">
                @can('update', $chirp)
                    <a href="{{ route('chirps.edit', $chirp) }}"
                        class="inline-flex items-center gap-1.5 rounded-radius border border-outline bg-surface px-3 py-1.5 text-sm font-medium text-on-surface transition hover:border-info/40 hover:bg-info/10 hover:text-info focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <x-lucide-pencil class="size-4 shrink-0" aria-hidden="true" />
                        <span>Editar</span>
                    </a>
                @endcan

                @can('delete', $chirp)
                    <button type="button"
                        x-on:click="$dispatch('open-delete-modal', { action: '{{ route('chirps.destroy', $chirp) }}', label: 'el chirp de {{ addslashes($chirp->user?->name ?? 'Anónimo') }}' })"
                        class="inline-flex items-center gap-1.5 rounded-radius border border-outline bg-surface px-3 py-1.5 text-sm font-medium text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger cursor-pointer">
                        <x-lucide-trash class="size-4 shrink-0" aria-hidden="true" />
                        <span>Eliminar</span>
                    </button>
                @endcan
            </div>
        </footer>
    </article>
</x-layout>
