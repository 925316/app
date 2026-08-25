<?php

use App\Models\Account;
use App\Models\AccountDevice;
use App\Models\UsageStatistic;
use Illuminate\Support\Facades\Blade;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('unauthenticated user is redirected to login from dashboard', function () {
    get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('admin can access dashboard', function () {
    $admin = createAdmin();

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('data-shell-theme="atelier"', false)
        ->assertSee('shell-atelier shell-atelier--sidebar', false)
        ->assertSee('data-app-shell-header-copy', false)
        ->assertSee('aria-label="Primary navigation"', false)
        ->assertSee('sidebar-link-active', false)
        ->assertSee('data-page="dashboard-admin"', false)
        ->assertSee('data-dashboard-stat-grid', false)
        ->assertSee('data-dashboard-panels', false)
        ->assertSee('data-dashboard-database', false)
        ->assertSee('id="app-main-content"', false);
});

it('sidebar nav links expose icon, visible label, and active state', function () {
    $html = Blade::render('<x-sidebar-nav-link href="/dashboard" :active="true" icon="home">Dashboard</x-sidebar-nav-link>');

    expect($html)
        ->toContain('aria-current="page"')
        ->toContain('href="/dashboard"')
        ->toContain('sidebar-link-active')
        ->toContain('sidebar-link-icon')
        ->toContain('sidebar-link-label');
});

it('app shell clears the fixed sidebar with a layout token instead of calc width coupling', function () {
    $account = createAdmin();

    actingAs($account);

    $html = Blade::render(<<<'BLADE'
        <x-app-sidebar-layout>
            <div>Dashboard content</div>
        </x-app-sidebar-layout>
    BLADE);

    $css = file_get_contents(resource_path('css/modules/sidebar.css'));

    expect($html)
        ->toContain('app-shell-content-column')
        ->toContain('data-sidebar-shell')
        ->not->toContain('lg:ml-60')
        ->not->toContain('lg:ml-16');

    expect($css)
        ->toContain('margin-left: var(--layout-sidebar-width);');
});

it('sidebar bottom cluster renders module nav panel, logout button, theme toggle, and language row', function () {
    $account = createAdmin();

    actingAs($account);

    $html = view('layouts.sidebar')->render();

    expect($html)
        ->toContain('data-sidebar-account')
        ->toContain('data-sidebar-nav-panel')
        ->toContain('data-sidebar-language-row')
        ->toContain('action="'.route('profile.update-locale').'"')
        ->toContain('name="locale"')
        ->toContain('x-ref="localeInput"')
        ->toContain('x-ref="localeTrigger"')
        ->toContain('data-sidebar-language-trigger')
        ->toContain('data-sidebar-language-menu')
        ->toContain('role="listbox"')
        ->toContain('role="option"')
        ->toContain('aria-controls="sidebar-locale-menu"')
        ->toContain('@keydown.down.prevent="openLocaleMenu()"')
        ->toContain('@keydown.enter.prevent="selectLocale(')
        ->toContain('x-transition.opacity')
        ->toContain('action="'.route('logout').'"')
        ->toContain('sidebar-locale-select')
        ->toContain('aria-label="Log out"')
        ->toContain('user-avatar')
        ->toContain('aria-pressed=')
        ->not->toContain('>Log Out<');
});

it('slide-over sidebar dialog exposes an accessible name', function () {
    $account = createAdmin();

    actingAs($account);

    $html = Blade::render(<<<'BLADE'
        <x-app-sidebar-layout>
            <div>Dashboard content</div>
        </x-app-sidebar-layout>
    BLADE);

    expect($html)
        ->toContain('aria-label="'.__('Primary navigation').'"')
        ->toContain('id="app-sidebar-title"');
});

it('sidebar language menu opens above the trigger instead of overflowing the viewport bottom', function () {
    $account = createAdmin();

    actingAs($account);

    $html = view('layouts.sidebar')->render();

    expect($html)
        ->toContain('x-transition.opacity');

    $css = file_get_contents(resource_path('css/modules/sidebar.css'));

    expect($css)
        ->toContain('bottom: calc(100% + 0.5rem);')
        ->not->toContain('left: calc(100% + 0.5rem);');
});

it('user with license can access dashboard', function () {
    $user = createUserWithLicense(1);

    actingAs($user)
        ->get(route('dashboard'))
        ->assertSuccessful();
});

it('user without license can access dashboard', function () {
    /** @var Account $user */
    $user = Account::factory()->create();

    actingAs($user)
        ->get(route('dashboard'))
        ->assertSuccessful();
});

it('admin sees the admin panel view', function () {
    $admin = createAdmin();

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewIs('dashboard.admin-panel')
        ->assertSee('data-dashboard-stat-grid', false)
        ->assertSee('data-dashboard-database', false)
        ->assertViewHasAll(['stats', 'recentActivity', 'databaseStatus']);
});

it('regular user sees the user panel view', function () {
    $user = createUserWithLicense(1);

    actingAs($user)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewIs('dashboard.user-panel')
        ->assertSee('data-page="dashboard-user"', false)
        ->assertSee('data-dashboard-summary', false)
        ->assertSee('data-dashboard-details', false)
        ->assertSee('data-dashboard-card="license-status"', false)
        ->assertSee('data-dashboard-card="device-status"', false)
        ->assertDontSee('text-purple-700', false)
        ->assertDontSee('text-indigo-700', false)
        ->assertViewHasAll(['userStats', 'activeLicense', 'boundDevices', 'usageTimeFormatted']);
});

it('expired admin level license user sees user panel', function () {
    $user = createUserWithLicense(7);
    $user->forceFill(['email_verified_at' => now()])->save();

    $staffLicense = $user->licenses()->first();
    expect($staffLicense)->not->toBeNull();
    $staffLicense?->update(['expires_at' => now()->subDay()]);

    actingAs($user)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewIs('dashboard.user-panel');
});

it('user dashboard counts only currently bound devices', function () {
    $user = createUserWithLicense(1);
    $user->forceFill(['email_verified_at' => now()])->save();

    AccountDevice::factory()->create([
        'account_id' => $user->id,
        'bound_at' => now(),
        'unbound_at' => null,
    ]);

    AccountDevice::factory()->create([
        'account_id' => $user->id,
        'bound_at' => now()->subDays(3),
        'unbound_at' => now()->subDay(),
    ]);

    $response = actingAs($user)
        ->get(route('dashboard'));

    $response->assertSuccessful()->assertViewIs('dashboard.user-panel');
    expect($response->viewData('boundDevices'))->toBe(1);
});

it('user dashboard falls back to 0h when usage statistics are empty', function () {
    $user = createUserWithLicense(1);
    $user->forceFill(['email_verified_at' => now()])->save();

    UsageStatistic::query()->delete();

    $response = actingAs($user)
        ->get(route('dashboard'));

    $response->assertSuccessful()->assertViewIs('dashboard.user-panel');
    expect($response->viewData('usageTimeFormatted'))->toBe('0h');
});
