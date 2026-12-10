<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">Offertes</h2>
            <a href="{{ route('quotes.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-sm font-semibold text-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                Nieuwe offerte
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Offerte</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Klant</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Eenmalig</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Per maand</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($quotes as $quote)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                        <div class="font-medium">#{{ $quote->id }}</div>
                                        <div class="text-gray-500">{{ $quote->created_at->format('d-m-Y H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div class="font-medium text-gray-900">{{ $quote->customer->company_name }}</div>
                                        <div>{{ $quote->customer->email }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-700">€ {{ number_format($quote->one_time_total, 2, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-700">€ {{ number_format($quote->monthly_total, 2, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <x-quote-status :status="$quote->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <a href="{{ route('quotes.show', $quote) }}" class="inline-flex min-h-11 items-center font-semibold text-indigo-700 underline decoration-indigo-300 decoration-2 underline-offset-4 hover:text-indigo-900">
                                            Bekijken
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">Nog geen offertes.</td>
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
            </section>
        </div>
    </div>
</x-app-layout>
