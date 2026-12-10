<x-mail::message>
# Offerte #{{ $quote->id }}

Beste {{ $customer->contact_name }},

Hartelijk dank voor het gesprek. Hieronder vindt u uw offerte voor {{ $customer->company_name }}.

<x-mail::table>
| Omschrijving | Aantal | Prijs | Bedrag |
| :----------- | -----: | ----: | -----: |
@foreach ($snapshot['lines'] as $line)
| {{ $line['label'] }} ({{ $line['type'] === 'monthly' ? 'per maand' : 'eenmalig' }}) | {{ $line['quantity'] }} | € {{ number_format($line['unit_price'], 2, ',', '.') }} | € {{ number_format($line['amount'], 2, ',', '.') }} |
@endforeach
</x-mail::table>

**Eenmalig:** € {{ number_format($snapshot['one_time_total'], 2, ',', '.') }}<br>
**Per maand:** € {{ number_format($snapshot['monthly_total'], 2, ',', '.') }}<br>
**Betaaltermijn:** {{ $snapshot['interval_label'] }} (€ {{ number_format($snapshot['term_total'], 2, ',', '.') }} per termijn)<br>
**Maling:** {{ $snapshot['grind_label'] }}

Alle bedragen zijn exclusief btw.

@if ($quote->intake_notes)
**Opmerkingen:**<br>
{{ $quote->intake_notes }}
@endif

Met vriendelijke groet,<br>
{{ config('app.name') }}
</x-mail::message>
