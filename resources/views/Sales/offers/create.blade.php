<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
                Nieuwe offerte
            </h2>
            <a href="{{ route('sales.offers.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Terug naar overzicht
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('sales.offers.store') }}" class="space-y-6">
                @csrf

                <section class="space-y-5 rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm">
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide">Klant en voorwaarden</h3>

                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700">Klant</label>
                        <select id="customer_id" name="customer_id" required class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            <option value="">Selecteer een klant</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected((string) old('customer_id', request('customer_id')) === (string) $customer->id)>
                                    {{ $customer->company_name }} — {{ $customer->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="payment_interval" class="block text-sm font-medium text-gray-700">Betaaltermijn</label>
                            <select id="payment_interval" name="payment_interval" required class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                <option value="maandelijks" @selected(old('payment_interval', 'maandelijks') === 'maandelijks')>Maandelijks</option>
                                <option value="driemaandelijks" @selected(old('payment_interval') === 'driemaandelijks')>Driemaandelijks</option>
                            </select>
                            @error('payment_interval')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="previous_contract_id" class="block text-sm font-medium text-gray-700">Wijziging van contract (optioneel)</label>
                            <select id="previous_contract_id" name="previous_contract_id" class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                <option value="">Geen eerdere contractversie</option>
                                @foreach ($previousContracts as $previousContract)
                                    <option value="{{ $previousContract->id }}" @selected((string) old('previous_contract_id', request('previous_contract_id')) === (string) $previousContract->id)>
                                        {{ $previousContract->contract_number }} — {{ $previousContract->customer->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('previous_contract_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="intake_notes" class="block text-sm font-medium text-gray-700">Toelichting</label>
                        <textarea id="intake_notes" name="intake_notes" rows="3" maxlength="10000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">{{ old('intake_notes') }}</textarea>
                        @error('intake_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="space-y-5 rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm">
                    <div>
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide">Machines en koffiebonen</h3>
                        <p class="mt-1 text-sm text-gray-600">Vul per regel een product en aantal in. Prijzen worden uit de productcatalogus overgenomen.</p>
                    </div>

                    <div class="space-y-4">
                        @for ($index = 0; $index < 10; $index++)
                            @php($item = $formItems[$index] ?? ['product_id' => '', 'quantity' => ''])
                            <div class="grid gap-3 border-b border-gray-100 pb-4 sm:grid-cols-[minmax(0,1fr)_10rem]">
                                <div>
                                    <label for="items_{{ $index }}_product_id" class="block text-sm font-medium text-gray-700">Product {{ $index + 1 }}</label>
                                    <select id="items_{{ $index }}_product_id" name="items[{{ $index }}][product_id]" class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                        <option value="">Geen product</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" @selected((string) ($item['product_id'] ?? '') === (string) $product->id)>
                                                {{ $product->name }} — € {{ number_format((float) $product->price, 2, ',', '.') }} per periode
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("items.$index.product_id")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="items_{{ $index }}_quantity" class="block text-sm font-medium text-gray-700">Aantal</label>
                                    <input id="items_{{ $index }}_quantity" name="items[{{ $index }}][quantity]" type="number" min="1" max="1000" value="{{ $item['quantity'] ?? '' }}" class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                    @error("items.$index.quantity")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endfor
                    </div>
                    @error('items')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-5 text-sm font-semibold text-barroc-gold hover:bg-barroc-gold hover:text-barroc-black">
                    Offerte aanmaken
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
