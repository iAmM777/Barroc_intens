<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-gray-500">Klantbezoek</p>
                <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">Intakeformulier en offerte</h2>
            </div>
            <a href="{{ route('quotes.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                Alle offertes
            </a>
        </div>
    </x-slot>

    @php
        $radioCard = 'flex min-h-14 cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-center text-base font-semibold text-gray-700 peer-checked:border-barroc-black peer-checked:bg-barroc-black peer-checked:text-barroc-gold peer-focus:ring-2 peer-focus:ring-barroc-gold peer-focus:ring-offset-2';
        $selectClass = 'mt-1 block min-h-14 w-full rounded-md border-gray-300 text-base shadow-sm focus:border-barroc-black focus:ring-barroc-gold';
    @endphp

    <div class="py-6 sm:py-8">
        <form
            method="POST"
            action="{{ route('quotes.store') }}"
            x-data="offerteForm({
                previewUrl: @js(route('quotes.preview')),
                csrfToken: @js(csrf_token()),
                initial: @js([
                    'machine_product_id' => (string) old('machine_product_id', ''),
                    'machine_quantity' => (int) old('machine_quantity', 1),
                    'beans_product_id' => (string) old('beans_product_id', ''),
                    'beans_kilograms' => (int) old('beans_kilograms', 1),
                    'grind_type' => (string) old('grind_type', ''),
                    'payment_interval' => (string) old('payment_interval', 'maandelijks'),
                ]),
            })"
            class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:px-8"
        >
            @csrf

            <div class="space-y-6">
                @if ($errors->any())
                    <div role="alert" class="rounded-md bg-red-50 p-4 text-sm text-red-800">
                        Controleer de gemarkeerde velden en probeer het opnieuw.
                    </div>
                @endif

                <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">1. Klant</h3>
                    <div>
                        <x-input-label for="customer_id" value="Klant *" />
                        <select id="customer_id" name="customer_id" required class="{{ $selectClass }}">
                            <option value="">Kies een klant</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected((int) old('customer_id', $selectedCustomerId) === $customer->id)>
                                    {{ $customer->company_name }} - {{ $customer->contact_name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                    </div>
                </section>

                <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">2. Machines</h3>
                    <div>
                        <x-input-label for="machine_product_id" value="Machinetype *" />
                        <select id="machine_product_id" name="machine_product_id" x-model="machine_product_id" required class="{{ $selectClass }}">
                            <option value="">Kies een machinetype</option>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}">{{ $machine->name }} - € {{ number_format($machine->price, 2, ',', '.') }} per maand</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('machine_product_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="machine_quantity" value="Aantal machines *" />
                        <input id="machine_quantity" name="machine_quantity" type="number" inputmode="numeric" min="1" max="1000" required x-model="machine_quantity" class="mt-1 block min-h-14 w-full rounded-md border-gray-300 text-xl font-semibold shadow-sm focus:border-barroc-black focus:ring-barroc-gold sm:w-48">
                        <x-input-error :messages="$errors->get('machine_quantity')" class="mt-2" />
                    </div>
                </section>

                <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">3. Koffiebonen</h3>
                    <div>
                        <x-input-label for="beans_product_id" value="Soort koffiebonen *" />
                        <select id="beans_product_id" name="beans_product_id" x-model="beans_product_id" required class="{{ $selectClass }}">
                            <option value="">Kies een soort</option>
                            @foreach ($beans as $bean)
                                <option value="{{ $bean->id }}">{{ $bean->name }} - € {{ number_format($bean->price, 2, ',', '.') }} per kg</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('beans_product_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="beans_kilograms" value="Aantal kilo *" />
                        <input id="beans_kilograms" name="beans_kilograms" type="number" inputmode="numeric" min="1" max="100000" required x-model="beans_kilograms" class="mt-1 block min-h-14 w-full rounded-md border-gray-300 text-xl font-semibold shadow-sm focus:border-barroc-black focus:ring-barroc-gold sm:w-48">
                        <x-input-error :messages="$errors->get('beans_kilograms')" class="mt-2" />
                    </div>
                    <fieldset>
                        <legend class="text-sm font-medium text-gray-700">Maling *</legend>
                        <div class="mt-1 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach (config('offerte.grind_types') as $value => $label)
                                <label>
                                    <input type="radio" name="grind_type" value="{{ $value }}" x-model="grind_type" required class="peer sr-only">
                                    <span class="{{ $radioCard }}">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('grind_type')" class="mt-2" />
                    </fieldset>
                </section>

                <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm sm:p-6">
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">4. Betaaltermijn en opmerkingen</h3>
                    <fieldset>
                        <legend class="text-sm font-medium text-gray-700">Betaaltermijn *</legend>
                        <div class="mt-1 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach (config('offerte.payment_intervals') as $value => $interval)
                                <label>
                                    <input type="radio" name="payment_interval" value="{{ $value }}" x-model="payment_interval" required class="peer sr-only">
                                    <span class="{{ $radioCard }}">{{ $interval['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('payment_interval')" class="mt-2" />
                    </fieldset>
                    <div>
                        <x-input-label for="intake_notes" value="Wensen en opmerkingen van de klant" />
                        <textarea id="intake_notes" name="intake_notes" rows="4" maxlength="10000" class="mt-1 block w-full resize-y rounded-md border-gray-300 text-base shadow-sm focus:border-barroc-black focus:ring-barroc-gold">{{ old('intake_notes') }}</textarea>
                        <x-input-error :messages="$errors->get('intake_notes')" class="mt-2" />
                    </div>
                </section>
            </div>

            <aside class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm lg:sticky lg:top-6">
                <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Berekening</h3>

                <template x-if="result">
                    <div class="space-y-4">
                        <dl class="space-y-3 text-sm">
                            <template x-for="line in result.lines" :key="line.key">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-gray-700">
                                        <span x-text="line.label"></span>
                                        <span class="block text-xs text-gray-500" x-text="line.quantity + ' × ' + money(line.unit_price) + (line.type === 'monthly' ? ' per maand' : ' eenmalig')"></span>
                                    </dt>
                                    <dd class="shrink-0 font-semibold text-gray-900" x-text="money(line.amount)"></dd>
                                </div>
                            </template>
                        </dl>
                        <dl class="space-y-2 border-t border-gray-200 pt-4">
                            <div class="flex justify-between gap-3">
                                <dt class="font-semibold text-gray-700">Eenmalig</dt>
                                <dd class="text-lg font-bold text-barroc-black" x-text="money(result.one_time_total)"></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="font-semibold text-gray-700">Per maand</dt>
                                <dd class="text-lg font-bold text-barroc-black" x-text="money(result.monthly_total)"></dd>
                            </div>
                            <div class="flex justify-between gap-3 text-sm text-gray-600">
                                <dt>Per betaaltermijn</dt>
                                <dd x-text="money(result.term_total)"></dd>
                            </div>
                        </dl>
                        <p class="text-xs text-gray-500">Bedragen exclusief btw. Het definitieve bedrag wordt bij het opslaan opnieuw berekend.</p>
                    </div>
                </template>
                <p x-show="!result" class="text-sm text-gray-600">Kies een machine, koffiebonen en maling om de prijs te zien.</p>

                <div class="space-y-3 border-t border-gray-200 pt-4">
                    <button type="submit" name="status" value="verzonden" class="inline-flex min-h-14 w-full items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-base font-semibold text-barroc-gold shadow-sm transition hover:border-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Opslaan en versturen naar klant
                    </button>
                    <button type="submit" name="status" value="openstaand" class="inline-flex min-h-14 w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-base font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Opslaan als openstaand
                    </button>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
