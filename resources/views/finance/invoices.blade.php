<x-app-layout>
    <x-slot name="header">Factuurbeheer</x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 px-6 py-4">
                    <h2 class="font-display text-2xl uppercase tracking-wide">Facturen</h2>
                    <form method="GET" action="{{ route('finance.invoices.index') }}" class="flex items-center gap-3">
                        <label for="status" class="text-sm font-medium text-gray-700">Filter</label>
                        <select id="status" name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                            <option value="alle" @selected($status === 'alle')>Alle facturen</option>
                            <option value="onbetaald" @selected($status === 'onbetaald')>Onbetaald</option>
                            <option value="betaald" @selected($status === 'betaald')>Betaald</option>
                            <option value="achterstallig" @selected($status === 'achterstallig')>Achterstallig</option>
                        </select>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Factuur</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Klant</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Bedrag</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Laatste herinnering</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($invoices as $invoice)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-semibold">{{ $invoice->invoice_number }}</div>
                                        @if ($invoice->order)
                                            <div class="text-xs text-gray-500">Order {{ $invoice->order->order_number }} - {{ str_replace('_', ' ', $invoice->order->status) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div>{{ $invoice->customer->company_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $invoice->customer->email }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">&euro; {{ number_format((float) $invoice->total_amount, 2, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-green-100 text-green-800' => $invoice->status === 'betaald',
                                            'bg-red-100 text-red-800' => $invoice->status === 'achterstallig',
                                            'bg-amber-100 text-amber-800' => $invoice->status === 'onbetaald',
                                        ])>
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $invoice->last_reminder_sent_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            @if ($invoice->status !== 'betaald')
                                                <form method="POST" action="{{ route('finance.invoices.paid', $invoice) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-md bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-800">
                                                        Zet op betaald
                                                    </button>
                                                </form>
                                                @if ($invoice->status === 'achterstallig' || ($invoice->period_end && $invoice->period_end->isPast()))
                                                    <form method="POST" action="{{ route('finance.invoices.reminder', $invoice) }}">
                                                        @csrf
                                                        <button type="submit" class="rounded-md border border-red-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                                                            Herinnering versturen
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Geen facturen gevonden.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($invoices->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $invoices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
