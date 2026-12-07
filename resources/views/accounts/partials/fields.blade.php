@props(['account' => null, 'departments'])

<div>
    <x-input-label for="name" value="Naam" />
    <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $account?->name)" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="email" value="E-mailadres" />
    <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $account?->email)" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="department_id" value="Afdeling" />
    <select id="department_id" name="department_id" class="block mt-1 w-full border-gray-300 focus:border-barroc-yellow focus:ring-barroc-yellow rounded-md shadow-sm" required>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected((int) old('department_id', $account?->department_id) === $department->id)>{{ $department->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
</div>

<div class="mt-4 flex gap-6">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_manager" value="0">
        <input type="checkbox" name="is_manager" value="1" class="rounded border-gray-300 text-barroc-dark focus:ring-barroc-yellow" @checked(old('is_manager', $account?->is_manager))>
        <span class="ms-2 text-sm">Leidinggevende</span>
    </label>

    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-barroc-dark focus:ring-barroc-yellow" @checked(old('is_active', $account?->is_active ?? true))>
        <span class="ms-2 text-sm">Actief</span>
    </label>
</div>
