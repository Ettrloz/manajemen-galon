<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

test('login screen can be rendered', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Email');
});

test('admin can log in with email', function () {
    $user = User::factory()->admin()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'rahasia123',
    ])
        ->assertSessionHasNoErrors()
        ->assertRedirectToRoute('owner.dashboard');

    $this->assertAuthenticatedAs($user);
});

test('users can not authenticate with an invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('two factor authentication is unavailable', function () {
    expect(Route::has('two-factor.login'))->toBeFalse();
});

test('password reset is unavailable', function () {
    expect(Route::has('password.request'))->toBeFalse();
    expect(Route::has('password.reset'))->toBeFalse();
});

test('seeded demo account uses the prototype password', function () {
    $this->seed();

    $this->post(route('login.store'), [
        'email' => 'budi@depotgalon.id',
        'password' => 'rahasia123',
    ])
        ->assertSessionHasNoErrors()
        ->assertRedirectToRoute('owner.dashboard');

    $this->assertAuthenticated();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirectToRoute('login');

    $this->assertGuest();
});
