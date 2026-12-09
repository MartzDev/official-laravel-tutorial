@props(['title' => null])

<!DOCTYPE html>
<html class="bg-surface text-on-surface" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name', 'Laravel') }}</title>

    <script>
        window.applyTheme = (mode, event = null) => {
            const updateDOM = () => {
                const scheme = mode === 'light' ? 'light' : mode === 'dark' ? 'dark' : 'light dark';
                document.documentElement.style.colorScheme = scheme;
                mode === 'system' ? localStorage.removeItem('theme') : localStorage.setItem('theme', mode);
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: mode } }));
            };

            if (!event || !document.startViewTransition) {
                updateDOM();
                return;
            }

            let x = event.clientX;
            let y = event.clientY;
            if (x === 0 && y === 0 && event.currentTarget) {
                const rect = event.currentTarget.getBoundingClientRect();
                x = rect.left + rect.width / 2;
                y = rect.top + rect.height / 2;
            }

            const r = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));

            document.documentElement.style.setProperty('--x', `${x}px`);
            document.documentElement.style.setProperty('--y', `${y}px`);
            document.documentElement.style.setProperty('--r', `${r}px`);

            document.startViewTransition(updateDOM);
        };

        applyTheme(localStorage.getItem('theme') || 'system');

        window.addEventListener('storage', (e) => {
            if (e.key === 'theme') {
                applyTheme(e.newValue || 'system');
            }
        });
    </script>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="min-h-svh bg-surface text-on-surface antialiased">
    <header class="flex items-center justify-between border-b border-outline bg-surface-alt px-4 py-3">
        <a href="{{ route('chirps.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-on-surface-strong hover:opacity-80">
            <x-lucide-arrow-left class="size-4" aria-hidden="true" />
            <span>{{ config('app.name', 'Laravel') }}</span>
        </a>

        <x-theme-switcher />
    </header>

    <main class="flex min-h-[calc(100svh-3.75rem)] items-center justify-center p-4">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>
</body>

</html>
