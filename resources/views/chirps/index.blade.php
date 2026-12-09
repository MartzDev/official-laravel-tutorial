<x-layout>
    <x-slot:title>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-on-surface-strong">Chirps</h1>
                <p class="mt-0.5 text-sm text-on-surface/80">
                    Administra, crea y explora las publicaciones recientes.
                </p>
            </div>

            @auth
                <a href="{{ route('chirps.create') }}"
                    class="inline-flex items-center gap-2 rounded-radius border border-primary bg-primary px-4 py-2 text-sm font-medium text-on-primary transition hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <x-lucide-plus class="size-4 shrink-0" aria-hidden="true" />
                    <span>Nuevo Chirp</span>
                </a>
            @endauth
        </div>
    </x-slot:title>

    @if ($search !== '')
        <div class="mb-4 flex items-center justify-between gap-2 rounded-radius border border-outline bg-surface-alt px-4 py-2.5 text-sm">
            <span>
                Mostrando resultados para <strong class="font-semibold text-on-surface-strong">"{{ $search }}"</strong>
                ({{ $chirps->total() }})
            </span>
            <a href="{{ route('chirps.index') }}"
                class="inline-flex items-center gap-1 text-xs font-medium text-on-surface underline-offset-2 hover:text-on-surface-strong hover:underline">
                <x-lucide-x class="size-3.5" aria-hidden="true" />
                Limpiar búsqueda
            </a>
        </div>
    @endif

    <div class="w-full overflow-x-auto rounded-radius border border-outline bg-surface">
        <table class="w-full text-left text-sm text-on-surface">
            <caption class="sr-only">Recent chirps</caption>
            <thead
                class="border-b border-outline bg-surface-alt text-xs uppercase tracking-wider text-on-surface-strong">
                <tr>
                    <th scope="col" class="p-4">Author</th>
                    <th scope="col" class="hidden p-4 md:table-cell">Member Since</th>
                    <th scope="col" class="p-4">Message</th>
                    <th scope="col" class="p-4">Likes</th>
                    <th scope="col" class="p-4">Time</th>
                    <th scope="col" class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline">
                @forelse ($chirps as $chirp)
                    <tr class="transition-colors hover:bg-primary/5">
                        <td class="p-4">
                            <div class="flex w-max items-center gap-2.5">
                                <img class="size-10 shrink-0 rounded-full object-cover"
                                    src="https://penguinui.s3.amazonaws.com/component-assets/avatar-8.webp" alt=""
                                    loading="lazy" />
                                <div class="flex flex-col">
                                    <span class="font-medium text-on-surface-strong">{{ $chirp->user?->name ?? 'Anónimo' }}</span>
                                    <span class="text-xs text-on-surface/75">{{ $chirp->user?->username ?? '@anonimo' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="hidden p-4 whitespace-nowrap md:table-cell">
                            {{ $chirp->user?->created_at?->diffForHumans() ?? '—' }}
                        </td>
                        <td class="min-w-60 max-w-md p-4" title="{{ $chirp->message }}">
                            <a href="{{ route('chirps.show', $chirp) }}"
                                class="block truncate text-on-surface hover:text-on-surface-strong hover:underline underline-offset-2">
                                {{ str($chirp->message)->limit(80) }}
                            </a>
                        </td>
                        <td class="p-4 whitespace-nowrap tabular-nums">{{ $chirp->likes }}</td>
                        <td class="p-4 whitespace-nowrap tabular-nums">{{ $chirp->created_at->diffForHumans() }}</td>
                        <td class="p-4">
                            <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                @auth
                                    <form method="POST" action="{{ route('chirps.like', $chirp) }}">
                                        @csrf
                                        <button type="submit"
                                            aria-pressed="{{ $chirp->liked_by_user ? 'true' : 'false' }}"
                                            aria-label="{{ $chirp->liked_by_user ? 'Quitar like al' : 'Dar like al' }} chirp de {{ $chirp->user?->name ?? 'Anónimo' }}"
                                            title="{{ $chirp->liked_by_user ? 'Quitar like' : 'Like' }}"
                                            @class([
                                                'inline-flex items-center justify-center rounded-radius border p-2 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-80 cursor-pointer',
                                                'border-danger/40 bg-danger/10 text-danger hover:bg-danger/20' => $chirp->liked_by_user,
                                                'border-outline bg-surface text-on-surface hover:border-danger/40 hover:bg-danger/10 hover:text-danger' => ! $chirp->liked_by_user,
                                            ])>
                                            <x-lucide-heart @class(['size-4 shrink-0', 'fill-current' => $chirp->liked_by_user])
                                                aria-hidden="true" />
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        aria-label="Inicia sesión para dar like" title="Inicia sesión para dar like"
                                        class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                        <x-lucide-heart class="size-4 shrink-0" aria-hidden="true" />
                                    </a>
                                @endauth

                                <a href="{{ route('chirps.show', $chirp) }}"
                                    aria-label="View chirp by {{ $chirp->user?->name ?? 'Anónimo' }}" title="Ver detalle"
                                    class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-80">
                                    <x-lucide-eye class="size-4 shrink-0" aria-hidden="true" />
                                </a>

                                @can('update', $chirp)
                                    <a href="{{ route('chirps.edit', $chirp) }}"
                                        aria-label="Edit chirp by {{ $chirp->user?->name ?? 'Anónimo' }}" title="Editar"
                                        class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-info/40 hover:bg-info/10 hover:text-info focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-80">
                                        <x-lucide-pencil class="size-4 shrink-0" aria-hidden="true" />
                                    </a>
                                @endcan

                                @can('delete', $chirp)
                                    <button type="button"
                                        x-on:click="$dispatch('open-delete-modal', { action: '{{ route('chirps.destroy', $chirp) }}', label: 'el chirp de {{ addslashes($chirp->user?->name ?? 'Anónimo') }}' })"
                                        aria-label="Delete chirp by {{ $chirp->user?->name ?? 'Anónimo' }}" title="Eliminar"
                                        class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger active:opacity-80 cursor-pointer">
                                        <x-lucide-trash class="size-4 shrink-0" aria-hidden="true" />
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-on-surface/75">
                            @if ($search !== '')
                                No se encontraron chirps para "{{ $search }}".
                            @else
                                Aún no hay chirps publicados.
                                <a href="{{ route('chirps.create') }}"
                                    class="ml-1 font-medium text-on-surface-strong underline underline-offset-2">
                                    Crea el primero
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-5">
        {{ $chirps->links() }}
    </div>
</x-layout>
