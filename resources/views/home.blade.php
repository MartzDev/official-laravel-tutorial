<x-layout>
    <x-slot:title>
        <h1 class="font-bold text-xl text-on-surface-strong">{{ config('app.name') }}</h1>
    </x-slot:title>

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
                                    <span class="font-medium text-on-surface-strong">{{ $chirp->user->name }}</span>
                                    <span class="text-xs text-on-surface/75">{{ $chirp->user->username }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="hidden p-4 whitespace-nowrap md:table-cell">
                            {{ $chirp->user->created_at->diffForHumans() }}
                        </td>
                        <td class="min-w-60 max-w-md p-4 truncate">{{ $chirp->message }}</td>
                        <td class="p-4 whitespace-nowrap tabular-nums">{{ $chirp->likes }}</td>
                        <td class="p-4 whitespace-nowrap tabular-nums">{{ $chirp->created_at->diffForHumans() }}</td>
                        <td class="p-4">
                            <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                <button type="button" aria-label="Like chirp by {{ $chirp->user->name }}"
                                    aria-pressed="false" title="Like"
                                    class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-80 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                                    <x-lucide-heart class="size-4 shrink-0" aria-hidden="true" />
                                </button>
                                <button type="button" aria-label="Edit chirp by {{ $chirp->user->name }}" title="Edit"
                                    class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-info/40 hover:bg-info/10 hover:text-info focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-80 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                                    <x-lucide-pencil class="size-4 shrink-0" aria-hidden="true" />
                                </button>
                                <button type="button" aria-label="Delete chirp by {{ $chirp->user->name }}" title="Delete"
                                    class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface p-2 text-on-surface transition hover:border-danger/40 hover:bg-danger/10 hover:text-danger focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger active:opacity-80 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                                    <x-lucide-trash class="size-4 shrink-0" aria-hidden="true" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-on-surface/75">
                            No chirps yet.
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