<?php

use Illuminate\Support\Facades\Route;

test('settings pages do not require password confirmation', function () {
    $middleware = Route::getRoutes()->getByName('security.edit')?->gatherMiddleware() ?? [];

    expect($middleware)->not->toContain('password.confirm');
});
