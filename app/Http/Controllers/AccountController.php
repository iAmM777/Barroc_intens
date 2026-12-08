<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        return view('accounts.index', [
            'users' => User::with('department')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('accounts.create', [
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        User::create([
            ...$request->validated(),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('accounts.index')->with('status', 'Medewerker aangemaakt.');
    }

    public function edit(User $user): View
    {
        return view('accounts.edit', [
            'account' => $user,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateAccountRequest $request, User $user): RedirectResponse
    {
        $attributes = $request->validated();

        if ($user->is($request->user())) {
            unset($attributes['is_manager'], $attributes['is_active']);
        }

        $user->update($attributes);

        return redirect()->route('accounts.index')->with('status', 'Medewerker bijgewerkt.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);

        $user->delete();

        return redirect()
            ->route('accounts.index')
            ->with('status', 'Account verwijderd. Historische gegevens blijven bewaard.');
    }
}
