<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

test('profile page is displayed', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Nama')
        ->assertSee('Email');
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::settings.profile')
        ->set('nama', 'Test User')
        ->set('email', 'test@example.com')
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    $user->refresh();

    expect($user->nama)->toBe('Test User')
        ->and($user->email)->toBe('test@example.com');
});

test('identifier is stored in lowercase so the user can still log in', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::settings.profile')
        ->set('nama', 'Test User')
        ->set('email', 'Test@Example.com')
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    expect($user->refresh()->email)->toBe('test@example.com');

    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => 'test@example.com',
        'password' => 'rahasia123',
    ])->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);
});

test('identifier must be unique regardless of case', function () {
    User::factory()->create([
        'email' => 'taken@example.com',
    ]);

    $this->actingAs(User::factory()->create());

    Livewire::test('pages::settings.profile')
        ->set('nama', 'Test User')
        ->set('email', 'Taken@Example.com')
        ->call('updateProfileInformation')
        ->assertHasErrors(['email']);
});

test('email verification is unavailable', function () {
    expect(Route::has('verification.notice'))->toBeFalse();
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'rahasia123')
        ->call('deleteUser')
        ->assertHasNoErrors()
        ->assertRedirect('/');

    expect($user->fresh())->toBeNull();
    expect(auth()->check())->toBeFalse();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'wrong-password')
        ->call('deleteUser')
        ->assertHasErrors(['password']);

    expect($user->fresh())->not->toBeNull();
});
