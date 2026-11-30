<?php

use App\Models\User;
use Database\Seeders\BarrocIntensSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds five departments and assigned internal test users idempotently', function () {
    $this->seed(BarrocIntensSeeder::class);
    $this->seed(BarrocIntensSeeder::class);

    $joris = User::where('email', 'joris.pulles@example.test')->firstOrFail();

    $this->assertDatabaseCount('departments', 5);
    $this->assertDatabaseCount('users', 5);
    expect($joris->department->name)->toBe('Management');
    expect($joris->is_manager)->toBeFalse();
    expect(Hash::check('password', $joris->password))->toBeTrue();
});
