<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Username')
        ->assertSee('WhatsApp');
});

test('new users can register as customers', function () {
    $this->post(route('register.store'), [
        'nama' => 'John Doe',
        'username' => 'John.Doe',
        'whatsapp' => '081234567890',
        'email' => 'John@Example.com',
        'alamat' => 'Jl. Melati No. 4, Lamongan',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'role' => 'pemilik',
    ])
        ->assertSessionHasNoErrors()
        ->assertRedirectToRoute('customer.dashboard');

    $this->assertAuthenticated();

    $user = User::where('email', 'john@example.com')->firstOrFail();

    expect($user->username)->toBe('john.doe')
        ->and($user->role)->toBe(UserRole::Customer);

    $this->assertDatabaseHas('pelanggan', [
        'user_id' => $user->id,
        'alamat' => 'Jl. Melati No. 4, Lamongan',
        'status_loyalitas' => 'Reguler',
    ]);
});

test('registration requires identity, address, and matching password', function () {
    $this->post(route('register.store'), [
        'nama' => 'John Doe',
        'password' => 'rahasia123',
        'password_confirmation' => 'bedabeda',
    ])->assertSessionHasErrors([
        'username',
        'whatsapp',
        'email',
        'alamat',
        'password',
    ]);

    $this->assertGuest();
});
