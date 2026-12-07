<x-app-layout>
    <x-slot name="header">Nieuwe medewerker</x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('accounts.store') }}">
                    @csrf

                    @include('accounts.partials.fields', ['account' => null])

                    <div class="mt-4">
                        <x-input-label for="password" value="Wachtwoord" />
                        <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password_confirmation" value="Wachtwoord bevestigen" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" required autocomplete="new-password" />
                    </div>

                    <div class="flex items-center justify-end mt-6 gap-3">
                        <a href="{{ route('accounts.index') }}" class="underline text-sm text-gray-600 hover:text-gray-900">Annuleren</a>
                        <x-primary-button>Aanmaken</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
