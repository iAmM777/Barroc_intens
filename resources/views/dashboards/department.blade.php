<x-app-layout>
    <x-slot name="header">
        {{ $department }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <p class="text-lg">Welkom, {{ Auth::user()->name }}. Dit is de omgeving van de afdeling <strong>{{ $department }}</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
