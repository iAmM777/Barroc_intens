<x-app-layout>
    <x-slot name="header">
        {{ $department }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <p class="text-lg">Welkom, {{ Auth::user()->name }}. Dit is de omgeving van de afdeling <strong>{{ $department }}</strong>.</p>
                    @if ($department === 'Finance')
                        <div class="mt-4">
                            <a href="{{ route('finance.invoices.index') }}" class="inline-flex items-center rounded-md border border-barroc-gold bg-barroc-gold px-4 py-2 text-sm font-semibold text-barroc-black hover:bg-amber-400">
                                Naar factuurbeheer
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
