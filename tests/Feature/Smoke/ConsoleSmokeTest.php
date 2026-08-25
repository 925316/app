<?php

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * HTTP-level smoke sweep: every authenticated console page must render 200
 * for both a licensed user and an admin, and redirect guests to login.
 * (Browser-level smoke via Pest v4 is deferred until the CI runner ships
 * with a Chromium install.)
 */
it('redirects guests away from console pages', function () {
    foreach (['/dashboard', '/licenses', '/devices', '/packages', '/profile'] as $uri) {
        get($uri)->assertRedirect('/login');
    }
});

it('renders all console pages for a licensed user', function () {
    actingAs(createUserWithLicense());

    foreach (['/dashboard', '/licenses', '/devices', '/packages', '/profile'] as $uri) {
        get($uri)->assertOk();
    }
});

it('renders every admin page for staff', function () {
    actingAs(createAdmin());

    $adminUris = [
        '/accounts',
        '/sessions',
        '/logs',
        '/api-signing-keys',
        '/devices/manage',
        '/packages/manage',
        '/packages/upload',
    ];

    foreach ($adminUris as $uri) {
        get($uri)->assertOk();
    }
});
