<x-app-layout>
    <x-slot name="header">Medewerker bewerken</x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('accounts.update', $account) }}">
                    @csrf
                    @method('PUT')

                    @include('accounts.partials.fields', ['account' => $account])

                    @if ($account->is(Auth::user()))
                        <p class="mt-4 text-sm text-gray-600">Je kunt je eigen rol en status niet wijzigen.</p>
                    @endif

                    <div class="flex items-center justify-end mt-6 gap-3">
                        <a href="{{ route('accounts.index') }}" class="underline text-sm text-gray-600 hover:text-gray-900">Annuleren</a>
                        <x-primary-button>Opslaan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
