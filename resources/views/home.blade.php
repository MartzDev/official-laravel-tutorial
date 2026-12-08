<x-layout>
    <x-slot:title>
        <h1 class="font-bold text-xl text-on-surface-strong">{{ config('app.name') }}</h1>
    </x-slot:title>

    <div class="block">
        <p class="font-medium text-lg text-on-surface-strong">Welcome to {{ config('app.name') }}</p>
        <p class="text-on-surface">This is your brand Laravel application. Time to make it sing (or chirp)!</p>
    </div>
</x-layout>