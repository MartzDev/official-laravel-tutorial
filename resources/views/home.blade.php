<x-layout>
    {{-- <x-slot:title>
        <h1 class="font-bold text-xl">{{ config('app.name') }}</h1>
    </x-slot:title> --}}

    <div class="block">
        <p class="font-medium text-lg dark:text-primary-dark">Welcome to {{ config('app.name') }}</p>
        <p class="dark:text-primary-dark">This is your brand Laravel application. Time to make it sing (or chirp)!</p>
    </div>
</x-layout>