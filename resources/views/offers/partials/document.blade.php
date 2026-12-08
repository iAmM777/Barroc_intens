<style>
    .offer-document { box-sizing: border-box; max-width: 860px; margin: 24px auto; padding: 48px; background: #fff; box-shadow: 0 1px 5px #0000001a; }
    .offer-document * { box-sizing: border-box; }
    .offer-document header { display: flex; justify-content: space-between; gap: 24px; padding-bottom: 24px; border-bottom: 3px solid #d2a52c; }
    .offer-document h1 { margin: 0; font-size: 28px; text-transform: uppercase; }
    .offer-document h2 { margin: 28px 0 12px; font-size: 18px; text-transform: uppercase; }
    .offer-document p { line-height: 1.5; }
    .offer-document .muted { color: #5b5b5b; }
    .offer-document .details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin: 28px 0; }
    .offer-document table { width: 100%; border-collapse: collapse; }
    .offer-document th, .offer-document td { padding: 10px 8px; border-bottom: 1px solid #dedede; text-align: left; }
    .offer-document th:last-child, .offer-document td:last-child { text-align: right; }
    .offer-document .totals { width: min(100%, 340px); margin: 20px 0 0 auto; }
    .offer-document .totals p { display: flex; justify-content: space-between; gap: 16px; margin: 8px 0; }
    .offer-document .signature { margin-top: 48px; padding: 18px; border: 1px solid #d1d5db; }
    @media print {
        .offer-page-navigation, .offer-page-header, .offer-screen-only { display: none !important; }
        .offer-page-shell { padding: 0 !important; }
        .offer-document { width: 100%; max-width: none; margin: 0; padding: 12mm; box-shadow: none; }
        .offer-document tr, .offer-document .signature { break-inside: avoid; }
        @page { size: A4; margin: 0; }
    }
    @media (max-width: 600px) {
        .offer-document { margin: 12px; padding: 24px 18px; }
        .offer-document header { flex-direction: column; }
        .offer-document .details { grid-template-columns: 1fr; }
    }
</style>

@php
    $monthlyTotal = $quote->items->sum(fn ($item) => (float) $item->unit_price * $item->quantity);
    $installationTotal = $quote->items->sum(fn ($item) => (float) $item->installation_cost * $item->quantity);
@endphp

<article class="offer-document">
    <header>
        <div>
            <h1>{{ $contract ? 'Contract' : 'Offerte' }}</h1>
            <p class="muted">Barroc Intens</p>
        </div>
        <div>
            <p><strong>Offertenummer:</strong> {{ $quote->id }}</p>
            @if ($contract)
                <p><strong>Contractnummer:</strong> {{ $contract->contract_number }}</p>
            @endif
            <p><strong>Datum:</strong> {{ ($contract?->signed_at ?? $quote->created_at)->format('d-m-Y') }}</p>
            <p><strong>Betaaltermijn:</strong> {{ ucfirst($quote->payment_interval) }}</p>
        </div>
    </header>

    <section class="details">
        <div>
            <h2>Opgesteld voor</h2>
            <p>
                <strong>{{ $quote->customer->company_name }}</strong><br>
                {{ $quote->customer->contact_name }}<br>
                {{ $quote->customer->billing_street }}<br>
                {{ $quote->customer->billing_postal_code }} {{ $quote->customer->billing_city }}<br>
                {{ $quote->customer->email }}
            </p>
        </div>
        <div>
            <h2>Levering</h2>
            <p>
                {{ $quote->customer->delivery_street }}<br>
                {{ $quote->customer->delivery_postal_code }} {{ $quote->customer->delivery_city }}
            </p>
            @if ($quote->previousContract)
                <p><strong>Wijziging op contract:</strong> {{ $quote->previousContract->contract_number }}</p>
            @endif
        </div>
    </section>

    <h2>Producten en tarieven</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Aantal</th>
                <th>Per periode</th>
                <th>Installatie per stuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quote->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>€ {{ number_format((float) $item->unit_price * $item->quantity, 2, ',', '.') }}</td>
                    <td>€ {{ number_format((float) $item->installation_cost, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p><strong>Totaal per periode</strong><strong>€ {{ number_format($monthlyTotal, 2, ',', '.') }}</strong></p>
        <p><span>Eenmalige installatie</span><span>€ {{ number_format($installationTotal, 2, ',', '.') }}</span></p>
    </div>

    @if ($quote->intake_notes)
        <section>
            <h2>Toelichting</h2>
            <p>{{ $quote->intake_notes }}</p>
        </section>
    @endif

    @if ($contract)
        <section class="signature">
            <h2>Digitale ondertekening</h2>
            <p>Ondertekend door <strong>{{ $contract->signed_by_name }}</strong></p>
            <p>Datum en tijd: {{ $contract->signed_at->format('d-m-Y H:i:s') }}</p>
        </section>
    @endif
</article>
