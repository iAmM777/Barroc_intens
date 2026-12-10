<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
                Offertes &amp; contracten
            </h2>
            <a href="{{ route('sales.offers.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-sm font-semibold text-barroc-gold hover:bg-barroc-gold hover:text-barroc-black">
                Nieuwe offerte
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden border-t-4 border-barroc-gold bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Offerte</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Klant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Verzonden</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Contract</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($quotes as $quote)
                                @php($contract = $quote->contracts->first())
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold">
                                        <a href="{{ route('sales.offers.show', $quote) }}" class="underline decoration-barroc-gold decoration-2 underline-offset-4">
                                            #{{ $quote->id }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-medium">{{ $quote->customer->company_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $quote->customer->contact_name }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                            {{ ucfirst($quote->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $quote->sent_at?->format('d-m-Y H:i') ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $contract?->contract_number ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        @if ($contract?->status === 'ondertekend')
                                            <a href="{{ route('sales.offers.create', ['customer_id' => $quote->customer_id, 'previous_contract_id' => $contract->id]) }}" class="font-semibold text-indigo-700 underline underline-offset-4">
                                                Contract wijzigen
                                            </a>
                                        @else
                                            <a href="{{ route('sales.offers.show', $quote) }}" class="font-semibold text-indigo-700 underline underline-offset-4">
                                                Bekijken
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Er zijn nog geen offertes. Maak een offerte aan om deze per e-mail te versturen.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($quotes->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $quotes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
