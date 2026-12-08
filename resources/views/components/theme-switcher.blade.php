<div x-data="{
        open: false,
        current: localStorage.getItem('theme') || 'system',
        select(mode, event) {
            this.current = mode;
            this.open = false;
            window.applyTheme(mode, event);
        }
    }" class="relative flex items-center self-stretch" x-on:theme-changed.window="current = $event.detail.theme"
    x-on:keydown.esc.window="open = false">
    <!-- Botón disparador -->
    <button type="button"
        class="flex items-center justify-center rounded-radius p-2 text-on-surface hover:bg-primary/5 hover:text-on-surface-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer"
        x-bind:class="open ? 'bg-primary/10' : ''" aria-haspopup="true" x-on:click="open = ! open"
        x-bind:aria-expanded="open" aria-label="Cambiar tema">
        <!-- Icono Sol (Claro) -->
        <x-lucide-sun x-show="current === 'light'" x-cloak class="size-5" />

        <!-- Icono Luna (Oscuro) -->
        <x-lucide-moon x-show="current === 'dark'" x-cloak class="size-5" />

        <!-- Icono Monitor (Sistema) -->
        <x-lucide-monitor x-show="current === 'system'" x-cloak class="size-5" />
    </button>

    <!-- Menú desplegable -->
    <div x-cloak x-show="open"
        class="absolute top-full right-0 z-20 mt-2 h-fit w-48 border divide-y divide-outline border-outline bg-surface rounded-radius"
        role="menu" x-on:click.outside="open = false" x-on:keydown.down.prevent="$focus.wrap().next()"
        x-on:keydown.up.prevent="$focus.wrap().previous()" x-transition="" x-trap="open">

        <div class="flex flex-col py-1.5">
            <button type="button" x-on:click="select('light', $event)" role="menuitem"
                x-bind:class="current === 'light' ? 'bg-primary/10 text-on-surface-strong' : 'text-on-surface hover:bg-primary/5 hover:text-on-surface-strong'"
                class="flex w-full items-center gap-2 px-2 py-1.5 text-left text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden cursor-pointer">
                <x-lucide-sun class="size-5" />
                <span>Claro</span>
            </button>

            <button type="button" x-on:click="select('dark', $event)" role="menuitem"
                x-bind:class="current === 'dark' ? 'bg-primary/10 text-on-surface-strong' : 'text-on-surface hover:bg-primary/5 hover:text-on-surface-strong'"
                class="flex w-full items-center gap-2 px-2 py-1.5 text-left text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden cursor-pointer">
                <x-lucide-moon class="size-5" />
                <span>Oscuro</span>
            </button>
        </div>

        <div class="flex flex-col py-1.5">
            <button type="button" x-on:click="select('system', $event)" role="menuitem"
                x-bind:class="current === 'system' ? 'bg-primary/10 text-on-surface-strong' : 'text-on-surface hover:bg-primary/5 hover:text-on-surface-strong'"
                class="flex w-full items-center gap-2 px-2 py-1.5 text-left text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden cursor-pointer">
                <x-lucide-monitor class="size-5" />
                <span>Sistema</span>
            </button>
        </div>
    </div>
</div>