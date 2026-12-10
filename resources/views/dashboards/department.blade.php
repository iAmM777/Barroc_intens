<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
            {{ $department }} dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm">
                <p class="text-lg">
                    Welkom, {{ Auth::user()->name }}. Dit is de omgeving van de afdeling
                    <strong>{{ $department }}</strong>.
                </p>
            </section>

            @if ($department === 'Sales')
                <section aria-labelledby="department-pages-heading" class="space-y-4">
                    <div>
                        <h3 id="department-pages-heading" class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">
                            Sales
                        </h3>
                        <p class="text-sm text-gray-600">Kies een onderdeel om verder te gaan.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <a href="{{ route('customers.index') }}" class="group rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-barroc-gold">
                            <h4 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Klanten</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-600">Bekijk klanten, klantgegevens en klantgeschiedenis.</p>
                            <span class="mt-4 inline-block text-sm font-semibold text-indigo-700 underline decoration-barroc-gold decoration-2 underline-offset-4">Naar klanten</span>
                        </a>

                        <a href="{{ route('sales.offers.index') }}" class="group rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-barroc-gold">
                            <h4 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Offertes &amp; contracten</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-600">Maak offertes, verstuur ze en volg ondertekeningen en contractwijzigingen.</p>
                            <span class="mt-4 inline-block text-sm font-semibold text-indigo-700 underline decoration-barroc-gold decoration-2 underline-offset-4">Naar offertes</span>
                        </a>
                    </div>

                    @can('manage-accounts')
                        <a href="{{ route('management.dashboard') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-indigo-700 underline decoration-barroc-gold decoration-2 underline-offset-4">
                            Naar het Management-dashboard
                        </a>
                    @endcan
                </section>
            @elseif ($department === 'Management')
                @can('manage-accounts')
                    <section aria-labelledby="department-pages-heading" class="space-y-4">
                        <div>
                            <h3 id="department-pages-heading" class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">
                                Beheer
                            </h3>
                            <p class="text-sm text-gray-600">Beheer afdelingen en medewerkers vanuit dit dashboard.</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <a href="{{ route('departments.index') }}" class="group rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-barroc-gold">
                                <h4 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Afdelingen</h4>
                                <p class="mt-2 text-sm leading-6 text-gray-600">Bekijk de afdelingen en de medewerkers die erbij horen.</p>
                                <span class="mt-4 inline-block text-sm font-semibold text-indigo-700 underline decoration-barroc-gold decoration-2 underline-offset-4">Naar afdelingen</span>
                            </a>

                            <a href="{{ route('accounts.index') }}" class="group rounded-lg border-t-4 border-barroc-gold bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-barroc-gold">
                                <h4 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Accountbeheer</h4>
                                <p class="mt-2 text-sm leading-6 text-gray-600">Beheer medewerkers, afdelingen en accounttoegang.</p>
                                <span class="mt-4 inline-block text-sm font-semibold text-indigo-700 underline decoration-barroc-gold decoration-2 underline-offset-4">Naar accountbeheer</span>
                            </a>
                        </div>
                    </section>
                @endcan
            @elseif ($department === 'Finance')
                <section aria-labelledby="department-pages-heading" class="space-y-4">
                    <div>
                        <h3 id="department-pages-heading" class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">
                            Finance
                        </h3>
                        <p class="text-sm text-gray-600">Beheer facturen en betalingsherinneringen.</p>
                    </div>

                    <a href="{{ route('finance.invoices.index') }}" class="group inline-flex min-h-11 items-center rounded-md border border-barroc-gold bg-barroc-gold px-4 py-2 text-sm font-semibold text-barroc-black hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-barroc-gold">
                        Naar factuurbeheer
                    </a>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
