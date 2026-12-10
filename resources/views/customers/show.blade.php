<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold uppercase tracking-wider text-gray-500">Klantbezoek</p>
                <h2 class="break-words font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
                    {{ $customer->company_name }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">{{ $customer->contact_name }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('customers.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                    Klanten
                </a>
                <a href="{{ route('customers.edit', $customer) }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-sm font-semibold text-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                    Klantgegevens bewerken
                </a>
                @if (auth()->user()->canManageQuotes())
                    <a href="{{ route('quotes.create', ['customer' => $customer->id]) }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-barroc-gold bg-barroc-gold px-4 text-sm font-semibold text-barroc-black hover:bg-white focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                        Nieuwe offerte
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <nav aria-label="Klantgeschiedenis" class="-mx-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
                <div class="flex min-w-max gap-2 border-b border-gray-200">
                    @foreach ($tabs as $tab => $label)
                        <a
                            href="{{ route('customers.show', ['customer' => $customer, 'tab' => $tab]) }}"
                            @if ($activeTab === $tab) aria-current="page" @endif
                            class="{{ $activeTab === $tab ? 'border-barroc-gold text-barroc-black' : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900' }} inline-flex min-h-12 items-center border-b-4 px-4 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-inset focus:ring-barroc-gold"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </nav>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <section aria-labelledby="history-heading" class="min-w-0 space-y-4">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h3 id="history-heading" class="font-display text-2xl font-semibold uppercase tracking-wide text-barroc-black">
                                {{ $tabs[$activeTab] }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-600">Klantcontact en activiteiten, nieuwste eerst.</p>
                        </div>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                            {{ $events->count() }} {{ $events->count() === 1 ? 'activiteit' : 'activiteiten' }}
                        </span>
                    </div>

                    @if ($events->isNotEmpty())
                        <ol class="space-y-4">
                            @foreach ($events as $event)
                                <li class="relative rounded-lg border-l-4 border-barroc-gold bg-white p-4 shadow-sm sm:p-5">
                                    <article class="space-y-3">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                                    {{ $tabs[$event['type']] }}
                                                </p>
                                                <h4 class="break-words text-lg font-semibold text-barroc-black">{{ $event['title'] }}</h4>
                                                @if ($event['detail'])
                                                    <p class="text-sm text-gray-600">{{ $event['detail'] }}</p>
                                                @endif
                                            </div>
                                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                                @if ($event['status'])
                                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                        {{ $event['status'] }}
                                                    </span>
                                                @endif
                                                <time datetime="{{ $event['date']->toIso8601String() }}" class="text-sm font-medium text-gray-600">
                                                    {{ $event['date']->format('d-m-Y H:i') }}
                                                </time>
                                            </div>
                                        </div>

                                        @if ($event['description'])
                                            <p class="break-words whitespace-pre-line text-sm leading-6 text-gray-700">{{ $event['description'] }}</p>
                                        @endif

                                        @if ($event['follow_up'])
                                            <p class="rounded-md bg-yellow-50 px-3 py-2 text-sm font-medium text-gray-800">
                                                Afspraak / opvolging: {{ $event['follow_up']->format('d-m-Y H:i') }}
                                            </p>
                                        @endif
                                    </article>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-300 bg-white px-5 py-10 text-center">
                            <p class="font-semibold text-gray-800">Nog geen {{ strtolower($tabs[$activeTab]) }}.</p>
                            <p class="mt-2 text-sm text-gray-600">Nieuwe klantactiviteiten verschijnen hier automatisch.</p>
                        </div>
                    @endif
                </section>

                <aside class="space-y-6 lg:sticky lg:top-6">
                    <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm">
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Contact en adressen</h3>

                        <div class="space-y-2">
                            <p class="font-semibold text-gray-900">{{ $customer->contact_name }}</p>
                            <a href="tel:{{ $customer->phone }}" class="inline-flex min-h-11 items-center break-all text-sm font-medium text-indigo-700 underline underline-offset-4 hover:text-indigo-900">
                                {{ $customer->phone }}
                            </a>
                            <a href="mailto:{{ $customer->email }}" class="flex min-h-11 items-center break-all text-sm font-medium text-indigo-700 underline underline-offset-4 hover:text-indigo-900">
                                {{ $customer->email }}
                            </a>
                        </div>

                        <div class="grid grid-cols-1 gap-4 border-t border-gray-200 pt-4 sm:grid-cols-2 lg:grid-cols-1">
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Factuuradres</h4>
                                <p class="mt-1 break-words text-sm leading-6 text-gray-800">
                                    {{ $customer->billing_street }}<br>
                                    {{ $customer->billing_postal_code }} {{ $customer->billing_city }}
                                </p>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Bezorgadres</h4>
                                <p class="mt-1 break-words text-sm leading-6 text-gray-800">
                                    {{ $customer->delivery_street }}<br>
                                    {{ $customer->delivery_postal_code }} {{ $customer->delivery_city }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-4 rounded-lg border-t-4 border-barroc-gold bg-white p-5 shadow-sm">
                        <div>
                            <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-barroc-black">Gesprek vastleggen</h3>
                            <p class="mt-1 text-sm leading-5 text-gray-600">Noteer wensen, afspraken en actiepunten voor het volgende contact.</p>
                        </div>

                        <form method="POST" action="{{ route('customers.notes.store', $customer) }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="note" class="block text-sm font-medium text-gray-700">Gespreksnotitie</label>
                                <textarea id="note" name="note" rows="5" required maxlength="10000" class="mt-1 block min-h-32 w-full resize-y rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold" placeholder="Wensen, gemaakte afspraken en opvolgacties...">{{ old('note') }}</textarea>
                                @error('note')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="appointment_date" class="block text-sm font-medium text-gray-700">Opvolgafspraak (optioneel)</label>
                                <input id="appointment_date" name="appointment_date" type="datetime-local" value="{{ old('appointment_date') }}" class="mt-1 block min-h-12 w-full rounded-md border-gray-300 shadow-sm focus:border-barroc-black focus:ring-barroc-gold">
                                @error('appointment_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-md border border-barroc-black bg-barroc-black px-4 text-sm font-semibold text-barroc-gold shadow-sm transition hover:border-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2">
                                Notitie opslaan
                            </button>
                        </form>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
