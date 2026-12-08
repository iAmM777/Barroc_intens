<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Offerte #{{ $quote->id }} — Barroc Intens</title>
    <style>
        body { margin: 0; background: #f3f4f6; color: #242424; font-family: Arial, sans-serif; }
        .actions { max-width: 860px; margin: 24px auto; padding: 20px; background: white; border-top: 4px solid #d2a52c; }
        .actions form { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; }
        .actions label { display: grid; flex: 1 1 240px; gap: 6px; font-size: 14px; font-weight: 600; }
        .actions input { min-height: 42px; padding: 0 10px; border: 1px solid #9ca3af; border-radius: 4px; font: inherit; }
        button { min-height: 42px; padding: 0 16px; border: 1px solid #242424; border-radius: 4px; background: #242424; color: #f4cb55; font-weight: 700; cursor: pointer; }
        .reject { border-color: #9b1c1c; background: white; color: #9b1c1c; }
        .print { margin-top: 12px; border-color: #9ca3af; background: white; color: #242424; }
        .error { margin-top: 8px; color: #b91c1c; font-size: 14px; }
        @media print { .actions { display: none; } body { background: white; } }
    </style>
</head>
<body>
    <section class="actions">
        <p>Controleer de offerte hieronder. Ondertekening wordt vastgelegd met uw naam en het tijdstip van bevestiging.</p>
        <form method="POST" action="{{ route('offers.sign.store', ['quote' => $quote, 'token' => $token]) }}">
            @csrf
            <label for="signed_by_name">
                Uw volledige naam
                <input id="signed_by_name" name="signed_by_name" type="text" maxlength="255" value="{{ old('signed_by_name') }}" required autocomplete="name">
                @error('signed_by_name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>
            <button type="submit">Offerte ondertekenen</button>
        </form>
        <form method="POST" action="{{ route('offers.sign.reject', ['quote' => $quote, 'token' => $token]) }}" style="margin-top: 12px;" onsubmit="return confirm('Weet u zeker dat u deze offerte wilt afwijzen?')">
            @csrf
            <button type="submit" class="reject">Offerte afwijzen</button>
        </form>
        <button type="button" class="print" onclick="window.print()">Afdrukken / opslaan als PDF</button>
    </section>

    @include('offers.partials.document', ['quote' => $quote, 'contract' => null])
</body>
</html>
