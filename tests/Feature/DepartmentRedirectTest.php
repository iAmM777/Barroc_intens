<?php

use App\Models\Department;
use App\Models\User;

it('redirects each employee to the dashboard of their own department after login', function (string $department, string $routeName) {
    $user = User::factory()->inDepartment($department)->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route($routeName));

    $this->assertAuthenticatedAs($user);
})->with(function () {
    foreach (Department::DASHBOARD_ROUTES as $department => $routeName) {
        yield $department => [$department, $routeName];
    }
});

it('shows the department dashboard to its own department', function () {
    $user = User::factory()->inDepartment('Finance')->create();

    $this->actingAs($user)->get(route('finance.dashboard'))->assertOk()->assertSee('Finance');
});

it('forbids access to the dashboard of another department', function () {
    $user = User::factory()->inDepartment('Sales')->create();

    $this->actingAs($user)->get(route('finance.dashboard'))->assertForbidden();
});

it('lets managers open any department dashboard', function () {
    $manager = User::factory()->manager()->inDepartment('Management')->create();

    $this->actingAs($manager)->get(route('finance.dashboard'))->assertOk();
});

it('sends /dashboard to the department dashboard', function () {
    $user = User::factory()->inDepartment('Inkoop')->create();

    $this->actingAs($user)->get('/dashboard')->assertRedirect(route('inkoop.dashboard'));
});

it('does not log in deactivated accounts', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out accounts that are deactivated during an active session', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->actingAs($user)->get('/profile')->assertRedirect(route('login'));

    $this->assertGuest();
});
