<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-gray-500">Offerte #{{ $quote->id }}</p>
                <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
                    {{ $quote->customer->company_name }}
                </h2>
            </div>
            <a href="{{ route('sales.offers.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Terug naar overzicht
            </a>
        </div>
    </x-slot>

    <div class="offer-page-shell space-y-6 py-8">
        <div class="offer-screen-only mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold">{{ ucfirst($quote->status) }}</span>
                @if ($quote->sent_at)
                    <span class="text-sm text-gray-600">Verzonden {{ $quote->sent_at->format('d-m-Y H:i') }}</span>
                @endif
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="button" onclick="window.print()" class="inline-flex min-h-11 items-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Afdrukken / opslaan als PDF
                </button>
                @if (in_array($quote->status, ['openstaand', 'verzonden'], true))
                    <form method="POST" action="{{ route('sales.offers.send', $quote) }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-barroc-black bg-barroc-black px-4 text-sm font-semibold text-barroc-gold hover:bg-barroc-gold hover:text-barroc-black">
                            {{ $quote->status === 'verzonden' ? 'Opnieuw verzenden' : 'Per e-mail verzenden' }}
                        </button>
                    </form>
                @endif
                @if ($contract?->status === 'ondertekend')
                    <a href="{{ route('sales.offers.create', ['customer_id' => $quote->customer_id, 'previous_contract_id' => $contract->id]) }}" class="inline-flex min-h-11 items-center rounded-md border border-barroc-gold bg-barroc-gold px-4 text-sm font-semibold text-barroc-black hover:bg-yellow-400">
                        Contract wijzigen
                    </a>
                @endif
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="offer-screen-only mx-auto max-w-5xl rounded-md bg-green-50 p-4 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @include('offers.partials.document', ['quote' => $quote, 'contract' => $contract])
    </div>
</x-app-layout>
