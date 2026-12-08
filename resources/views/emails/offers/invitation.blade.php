<p>Beste {{ $quote->customer->contact_name }},</p>

<p>
    Hierbij ontvangt u de offerte voor {{ $quote->customer->company_name }}.
    Bekijk de offerte en onderteken of wijs deze af via de beveiligde link hieronder.
    U kunt het document vanuit uw browser afdrukken of als PDF opslaan.
</p>

<p>
    <a href="{{ $signingUrl }}">Offerte bekijken</a>
</p>

<p>
    De offerte bevat {{ $quote->items->count() }} productregel(s).
    De gekozen betaaltermijn is {{ $quote->payment_interval }}.
</p>

<p>Met vriendelijke groet,<br>Barroc Intens</p>
