<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nieuwe klant/prospect
            </h2>
            <a href="{{ route('customers.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">
                Terug naar klanten
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-8 rounded-lg bg-white p-6 shadow-sm sm:p-8">
                @csrf

                <section class="space-y-5">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Bedrijfs- en contactgegevens</h3>
                        <p class="mt-1 text-sm text-gray-600">Velden met * zijn verplicht.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="company_name" value="Bedrijfsnaam *" />
                            <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full" :value="old('company_name')" required autofocus />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="contact_name" value="Contactpersoon *" />
                            <x-text-input id="contact_name" name="contact_name" type="text" class="mt-1 block w-full" :value="old('contact_name')" required />
                            <x-input-error :messages="$errors->get('contact_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="E-mailadres *" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="phone" value="Telefoonnummer *" />
                            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone')" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kvk_number" value="KvK-nummer" />
                            <x-text-input id="kvk_number" name="kvk_number" type="text" class="mt-1 block w-full" :value="old('kvk_number')" />
                            <x-input-error :messages="$errors->get('kvk_number')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="vat_number" value="Btw-nummer" />
                            <x-text-input id="vat_number" name="vat_number" type="text" class="mt-1 block w-full" :value="old('vat_number')" />
                            <x-input-error :messages="$errors->get('vat_number')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="space-y-5 border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Factuuradres</h3>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div class="sm:col-span-3">
                            <x-input-label for="billing_street" value="Straat en huisnummer *" />
                            <x-text-input id="billing_street" name="billing_street" type="text" class="mt-1 block w-full" :value="old('billing_street')" required />
                            <x-input-error :messages="$errors->get('billing_street')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="billing_postal_code" value="Postcode *" />
                            <x-text-input id="billing_postal_code" name="billing_postal_code" type="text" class="mt-1 block w-full" :value="old('billing_postal_code')" required />
                            <x-input-error :messages="$errors->get('billing_postal_code')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="billing_city" value="Plaats *" />
                            <x-text-input id="billing_city" name="billing_city" type="text" class="mt-1 block w-full" :value="old('billing_city')" required />
                            <x-input-error :messages="$errors->get('billing_city')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="space-y-5 border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Afleveradres</h3>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div class="sm:col-span-3">
                            <x-input-label for="delivery_street" value="Straat en huisnummer *" />
                            <x-text-input id="delivery_street" name="delivery_street" type="text" class="mt-1 block w-full" :value="old('delivery_street')" required />
                            <x-input-error :messages="$errors->get('delivery_street')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="delivery_postal_code" value="Postcode *" />
                            <x-text-input id="delivery_postal_code" name="delivery_postal_code" type="text" class="mt-1 block w-full" :value="old('delivery_postal_code')" required />
                            <x-input-error :messages="$errors->get('delivery_postal_code')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="delivery_city" value="Plaats *" />
                            <x-text-input id="delivery_city" name="delivery_city" type="text" class="mt-1 block w-full" :value="old('delivery_city')" required />
                            <x-input-error :messages="$errors->get('delivery_city')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="space-y-2 border-t border-gray-200 pt-6">
                    <x-input-label for="payment_method" value="Betaalwijze *" />
                    <select id="payment_method" name="payment_method" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:max-w-md">
                        <option value="">Kies een betaalwijze</option>
                        <option value="factuur" @selected(old('payment_method') === 'factuur')>Factuur</option>
                        <option value="automatische_incasso" @selected(old('payment_method') === 'automatische_incasso')>Automatische incasso</option>
                    </select>
                    <x-input-error :messages="$errors->get('payment_method')" />
                </section>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('customers.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Annuleren
                    </a>
                    <x-primary-button>Klant/prospect opslaan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
