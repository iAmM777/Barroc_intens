<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
                Klant bewerken: {{ $customer->company_name }}
            </h2>
            <a href="{{ route('customers.index') }}" class="text-sm font-medium text-barroc-black underline decoration-barroc-gold decoration-2 underline-offset-4 hover:text-yellow-700">
                Terug naar klanten
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <section class="space-y-6 border-t-4 border-barroc-gold bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">Bedrijfs- en contactgegevens</h3>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="company_name" class="block text-sm font-medium text-gray-700">Bedrijfsnaam</label>
                            <input id="company_name" name="company_name" type="text" required value="{{ old('company_name', $customer->company_name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('company_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="contact_name" class="block text-sm font-medium text-gray-700">Contactpersoon</label>
                            <input id="contact_name" name="contact_name" type="text" required value="{{ old('contact_name', $customer->contact_name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('contact_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">E-mailadres</label>
                            <input id="email" name="email" type="email" required value="{{ old('email', $customer->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Telefoonnummer</label>
                            <input id="phone" name="phone" type="text" required value="{{ old('phone', $customer->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="kvk_number" class="block text-sm font-medium text-gray-700">KvK-nummer</label>
                            <input id="kvk_number" name="kvk_number" type="text" value="{{ old('kvk_number', $customer->kvk_number) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('kvk_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="vat_number" class="block text-sm font-medium text-gray-700">Btw-nummer</label>
                            <input id="vat_number" name="vat_number" type="text" value="{{ old('vat_number', $customer->vat_number) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('vat_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-6 border-t-4 border-barroc-gold bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">Factuuradres</h3>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="billing_street" class="block text-sm font-medium text-gray-700">Straat en huisnummer</label>
                            <input id="billing_street" name="billing_street" type="text" required value="{{ old('billing_street', $customer->billing_street) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('billing_street') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="billing_postal_code" class="block text-sm font-medium text-gray-700">Postcode</label>
                            <input id="billing_postal_code" name="billing_postal_code" type="text" required value="{{ old('billing_postal_code', $customer->billing_postal_code) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('billing_postal_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="billing_city" class="block text-sm font-medium text-gray-700">Plaats</label>
                            <input id="billing_city" name="billing_city" type="text" required value="{{ old('billing_city', $customer->billing_city) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('billing_city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-6 border-t-4 border-barroc-gold bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">Bezorgadres</h3>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="delivery_street" class="block text-sm font-medium text-gray-700">Straat en huisnummer</label>
                            <input id="delivery_street" name="delivery_street" type="text" required value="{{ old('delivery_street', $customer->delivery_street) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('delivery_street') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="delivery_postal_code" class="block text-sm font-medium text-gray-700">Postcode</label>
                            <input id="delivery_postal_code" name="delivery_postal_code" type="text" required value="{{ old('delivery_postal_code', $customer->delivery_postal_code) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('delivery_postal_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="delivery_city" class="block text-sm font-medium text-gray-700">Plaats</label>
                            <input id="delivery_city" name="delivery_city" type="text" required value="{{ old('delivery_city', $customer->delivery_city) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                            @error('delivery_city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-6 border-t-4 border-barroc-gold bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">Betaling en klantstatus</h3>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Betaalmethode</label>
                            <select id="payment_method" name="payment_method" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                <option value="factuur" @selected(old('payment_method', $customer->payment_method) === 'factuur')>Factuur</option>
                                <option value="automatische_incasso" @selected(old('payment_method', $customer->payment_method) === 'automatische_incasso')>Automatische incasso</option>
                            </select>
                            @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Klantstatus</label>
                            <select id="status" name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                <option value="prospect" @selected(old('status', $customer->status) === 'prospect')>Prospect</option>
                                <option value="actief" @selected(old('status', $customer->status) === 'actief')>Actief</option>
                                <option value="opgezegd" @selected(old('status', $customer->status) === 'opgezegd')>Opgezegd</option>
                            </select>
                            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <a href="{{ route('customers.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Annuleren
                    </a>
                    <button type="submit" class="rounded-md border border-barroc-black bg-barroc-black px-4 py-2 text-sm font-semibold text-barroc-gold shadow-sm transition hover:border-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Wijzigingen opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
