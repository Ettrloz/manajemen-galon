<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('owner.dashboard'))
        ->assertRedirectToRoute('login');
});

test('admins can visit the owner dashboard', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('owner.dashboard'))->assertOk();
});

test('dashboard renders summary cards', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('owner.dashboard'))
        ->assertOk()
        ->assertSee('Omzet 30 Hari')
        ->assertSee('Stok Saat Ini');
});
