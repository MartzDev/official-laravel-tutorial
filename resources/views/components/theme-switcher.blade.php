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
        <svg x-show="current === 'light'" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
            fill="currentColor" class="size-5 shrink-0" aria-hidden="true">
            <path
                d="M10 2a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 2ZM10 15a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 15ZM10 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6ZM15.657 5.404a.75.75 0 1 0-1.06-1.06l-1.061 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM6.464 14.596a.75.75 0 1 0-1.06-1.06l-1.06 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM18 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 18 10ZM5 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 5 10ZM14.596 15.657a.75.75 0 0 0 1.06-1.06l-1.06-1.061a.75.75 0 1 0-1.06 1.06l1.06 1.06ZM5.404 6.464a.75.75 0 0 0 1.06-1.06l-1.06-1.06a.75.75 0 1 0-1.061 1.06l1.06 1.06Z" />
        </svg>

        <!-- Icono Luna (Oscuro) -->
        <svg x-show="current === 'dark'" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
            fill="currentColor" class="size-5 shrink-0" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M7.455 2.004a.75.75 0 0 1 .26.77 7 7 0 0 0 9.958 7.967.75.75 0 0 1 1.067.853A8.5 8.5 0 1 1 6.647 1.921a.75.75 0 0 1 .808.083Z"
                clip-rule="evenodd" />
        </svg>

        <!-- Icono Monitor (Sistema) -->
        <svg x-show="current === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
            fill="currentColor" class="size-5 shrink-0" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M2 4.25A2.25 2.25 0 0 1 4.25 2h11.5A2.25 2.25 0 0 1 18 4.25v8.5A2.25 2.25 0 0 1 15.75 15h-3.105a3.501 3.501 0 0 0 1.1 1.677A.75.75 0 0 1 13.26 18H6.74a.75.75 0 0 1-.484-1.323A3.501 3.501 0 0 0 7.355 15H4.25A2.25 2.25 0 0 1 2 12.75v-8.5Zm1.5 0a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 .75.75v7.5a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-7.5Z"
                clip-rule="evenodd" />
        </svg>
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
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 shrink-0"
                    aria-hidden="true">
                    <path
                        d="M10 2a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 2ZM10 15a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 15ZM10 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6ZM15.657 5.404a.75.75 0 1 0-1.06-1.06l-1.061 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM6.464 14.596a.75.75 0 1 0-1.06-1.06l-1.06 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM18 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 18 10ZM5 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 5 10ZM14.596 15.657a.75.75 0 0 0 1.06-1.06l-1.06-1.061a.75.75 0 1 0-1.06 1.06l1.06 1.06ZM5.404 6.464a.75.75 0 0 0 1.06-1.06l-1.06-1.06a.75.75 0 1 0-1.061 1.06l1.06 1.06Z" />
                </svg>
                <span>Claro</span>
            </button>

            <button type="button" x-on:click="select('dark', $event)" role="menuitem"
                x-bind:class="current === 'dark' ? 'bg-primary/10 text-on-surface-strong' : 'text-on-surface hover:bg-primary/5 hover:text-on-surface-strong'"
                class="flex w-full items-center gap-2 px-2 py-1.5 text-left text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 shrink-0"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M7.455 2.004a.75.75 0 0 1 .26.77 7 7 0 0 0 9.958 7.967.75.75 0 0 1 1.067.853A8.5 8.5 0 1 1 6.647 1.921a.75.75 0 0 1 .808.083Z"
                        clip-rule="evenodd" />
                </svg>
                <span>Oscuro</span>
            </button>
        </div>

        <div class="flex flex-col py-1.5">
            <button type="button" x-on:click="select('system', $event)" role="menuitem"
                x-bind:class="current === 'system' ? 'bg-primary/10 text-on-surface-strong' : 'text-on-surface hover:bg-primary/5 hover:text-on-surface-strong'"
                class="flex w-full items-center gap-2 px-2 py-1.5 text-left text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 shrink-0"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M2 4.25A2.25 2.25 0 0 1 4.25 2h11.5A2.25 2.25 0 0 1 18 4.25v8.5A2.25 2.25 0 0 1 15.75 15h-3.105a3.501 3.501 0 0 0 1.1 1.677A.75.75 0 0 1 13.26 18H6.74a.75.75 0 0 1-.484-1.323A3.501 3.501 0 0 0 7.355 15H4.25A2.25 2.25 0 0 1 2 12.75v-8.5Zm1.5 0a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 .75.75v7.5a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-7.5Z"
                        clip-rule="evenodd" />
                </svg>
                <span>Sistema</span>
            </button>
        </div>
    </div>
</div>
