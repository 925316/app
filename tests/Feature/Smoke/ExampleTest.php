<?php

use App\Models\Account;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('guest homepage renders the marketing experience with theme toggle support', function () {
    get('/')
        ->assertOk()
        ->assertSeeText('Your license, your device - activated in minutes.')
        ->assertSeeText('Redeem your card-key license right after sign-up - no waiting on support.')
        ->assertSeeText('Each license binds to one PC. Your hardware ID is stored only as a SHA-256 hash.')
        ->assertSeeText('The client checks for stable releases automatically and installs verified packages.')
        ->assertSeeText('Unbind or reset your device from the console when you switch machines.')
        ->assertSeeText('Your device identity is protected by design.')
        ->assertSeeText('No plaintext hardware IDs, ever.')
        ->assertSeeText('Sign In')
        ->assertSeeText('Create Account')
        ->assertSeeText('Platform snapshot')
        ->assertSeeText('Four tools. One home.')
        ->assertDontSeeText('CPP_CLIENT_VERIFICATION.md')
        ->assertDontSeeText('atelier')
        ->assertSee("x-bind:aria-label=\"dark ? 'Switch to light mode' : 'Switch to dark mode'\"", false)
        ->assertSee('x-bind:aria-pressed="dark ? \'true\' : \'false\'"', false)
        ->assertSee("const savedTheme = localStorage.getItem('theme');", false)
        ->assertSee("const hasSavedTheme = savedTheme === 'dark' || savedTheme === 'light';", false)
        ->assertSee(': true;', false)
        ->assertDontSee("const savedTheme = localStorage.getItem('theme') ?? 'dark';", false)
        ->assertDontSee("if (localStorage.getItem('theme') === null)", false)
        ->assertSee('x-data="landingSignalBoard({', false)
        ->assertSee('landing-toggle-shell', false)
        ->assertSee('landing-rainbow-bar', false)
        ->assertDontSee('href="CPP_CLIENT_VERIFICATION.md"', false)
        ->assertDontSee('document.addEventListener(\'alpine:init\'', false);
});

test('authenticated homepage swaps guest CTAs for the dashboard action and still shows the theme toggle', function () {
    $account = Account::factory()->active()->verified()->create();

    actingAs($account)
        ->get('/')
        ->assertOk()
        ->assertSeeText('Open Dashboard')
        ->assertDontSeeText('Sign In')
        ->assertDontSeeText('Create Account')
        ->assertSee("x-bind:aria-label=\"dark ? 'Switch to light mode' : 'Switch to dark mode'\"", false)
        ->assertSee('href="'.route('dashboard').'"', false);
});
