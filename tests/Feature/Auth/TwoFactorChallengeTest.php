<?php

use Illuminate\Support\Facades\Route;

test('two factor challenge routes are not registered', function () {
    expect(Route::has('two-factor.login'))->toBeFalse();
    expect(Route::has('two-factor.login.store'))->toBeFalse();
});
