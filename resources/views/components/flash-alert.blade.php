@if (session('status'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.opacity
        role="status" aria-live="polite"
        class="mx-5 mt-5 flex items-center justify-between gap-3 rounded-radius border border-success/40 bg-success/10 px-4 py-3 text-sm text-on-surface-strong">
        <div class="flex items-center gap-2.5">
            <x-lucide-circle-check class="size-5 shrink-0 text-success" aria-hidden="true" />
            <span>{{ session('status') }}</span>
        </div>
        <button type="button" x-on:click="show = false" aria-label="Cerrar notificación"
            class="inline-flex items-center justify-center rounded-radius p-1 text-on-surface transition hover:bg-primary/10 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer">
            <x-lucide-x class="size-4" aria-hidden="true" />
        </button>
    </div>
@endif
