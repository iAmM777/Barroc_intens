<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold uppercase tracking-wider text-gray-500">Offerte #{{ $quote->id }}</p>
                <h2 class="break-words font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">{{ $quote->customer->company_name }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <x-quote-status :status="$quote->status" />
                <a href="{{ route('quotes.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                    Alle offertes
                </a>
            </div>
        </div>
    </x-slot>

    @php($snapshot = $quote->pricing_snapshot)

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Klant en intake</h3>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Contactpersoon</dt>
                        <dd class="mt-1 text-gray-900">{{ $quote->customer->contact_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">E-mailadres</dt>
                        <dd class="mt-1 break-all text-gray-900">{{ $quote->customer->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Maling</dt>
                        <dd class="mt-1 text-gray-900">{{ $snapshot['grind_label'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Betaaltermijn</dt>
                        <dd class="mt-1 text-gray-900">{{ $snapshot['interval_label'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Gemaakt door</dt>
                        <dd class="mt-1 text-gray-900">{{ $quote->creator->name }} op {{ $quote->created_at->format('d-m-Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Verzonden</dt>
                        <dd class="mt-1 text-gray-900">{{ $quote->sent_at?->format('d-m-Y H:i') ?? 'Nog niet verzonden' }}</dd>
                    </div>
                </dl>
                @if ($quote->intake_notes)
                    <p class="whitespace-pre-line break-words border-t border-gray-200 pt-4 text-sm leading-6 text-gray-700">{{ $quote->intake_notes }}</p>
                @endif
            </section>

            <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Berekening</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-medium uppercase tracking-wide text-gray-500">
                                <th scope="col" class="py-2 pr-4">Omschrijving</th>
                                <th scope="col" class="px-4 py-2 text-right">Aantal</th>
                                <th scope="col" class="px-4 py-2 text-right">Prijs</th>
                                <th scope="col" class="py-2 pl-4 text-right">Bedrag</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($snapshot['lines'] as $line)
                                <tr>
                                    <td class="py-3 pr-4 text-gray-900">
                                        {{ $line['label'] }}
                                        <span class="block text-xs text-gray-500">{{ $line['type'] === 'monthly' ? 'per maand' : 'eenmalig' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-gray-700">{{ $line['quantity'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-gray-700">€ {{ number_format($line['unit_price'], 2, ',', '.') }}</td>
                                    <td class="whitespace-nowrap py-3 pl-4 text-right font-semibold text-gray-900">€ {{ number_format($line['amount'], 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <dl class="space-y-2 border-t border-gray-200 pt-4">
                    <div class="flex justify-between gap-3">
                        <dt class="font-semibold text-gray-700">Eenmalig</dt>
                        <dd class="text-lg font-bold text-barroc-black">€ {{ number_format($quote->one_time_total, 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="font-semibold text-gray-700">Per maand</dt>
                        <dd class="text-lg font-bold text-barroc-black">€ {{ number_format($quote->monthly_total, 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 text-sm text-gray-600">
                        <dt>Per betaaltermijn ({{ $snapshot['interval_label'] }})</dt>
                        <dd>€ {{ number_format($snapshot['term_total'], 2, ',', '.') }}</dd>
                    </div>
                </dl>
                <p class="text-xs text-gray-500">Bedragen exclusief btw, zoals vastgelegd op het moment van aanmaken.</p>
            </section>

            @if ($quote->status === 'openstaand')
                <form method="POST" action="{{ route('quotes.send', $quote) }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-14 w-full items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-base font-semibold text-barroc-gold shadow-sm transition hover:border-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Offerte nu versturen naar {{ $quote->customer->email }}
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
