<?php

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Route;

test('email verification routes are not registered', function () {
    expect(Route::has('verification.notice'))->toBeFalse();
    expect(Route::has('verification.verify'))->toBeFalse();
    expect(Route::has('verification.send'))->toBeFalse();
});

test('users are not required to verify their email address', function () {
    expect(User::factory()->create())->not->toBeInstanceOf(MustVerifyEmail::class);
});
