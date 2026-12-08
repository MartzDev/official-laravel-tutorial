<div x-data="{
        open: false,
        action: '',
        label: '',
        openModal(detail) {
            this.action = detail.action;
            this.label = detail.label || 'este elemento';
            this.open = true;
        },
        closeModal() {
            this.open = false;
        }
    }" x-on:open-delete-modal.window="openModal($event.detail)" x-on:keydown.esc.window="closeModal()"
    x-cloak x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog"
    aria-modal="true" aria-labelledby="delete-modal-title">

    <!-- Backdrop -->
    <div x-show="open" x-transition.opacity x-on:click="closeModal()"
        class="fixed inset-0 bg-neutral-950/40 backdrop-blur-xs" aria-hidden="true"></div>

    <!-- Dialog -->
    <div x-show="open" x-transition.scale.95 x-trap.noscroll="open"
        class="relative z-10 w-full max-w-md rounded-radius border border-outline bg-surface p-6 shadow-xl">
        <div class="flex items-start gap-3">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-danger/10 text-danger">
                <x-lucide-triangle-alert class="size-5" aria-hidden="true" />
            </div>
            <div class="flex-1">
                <h2 id="delete-modal-title" class="text-base font-semibold text-on-surface-strong">
                    Confirmar eliminación
                </h2>
                <p class="mt-1 text-sm text-on-surface">
                    ¿Seguro que deseas eliminar <span class="font-medium text-on-surface-strong" x-text="label"></span>?
                    Esta acción no se puede deshacer.
                </p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button" x-on:click="closeModal()"
                class="inline-flex items-center justify-center rounded-radius border border-outline bg-surface px-4 py-2 text-sm font-medium text-on-surface transition hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer">
                Cancelar
            </button>

            <form method="POST" x-bind:action="action">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-radius border border-danger bg-danger px-4 py-2 text-sm font-medium text-on-danger transition hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger cursor-pointer">
                    <x-lucide-trash class="size-4" aria-hidden="true" />
                    <span>Eliminar</span>
                </button>
            </form>
        </div>
    </div>
</div>
