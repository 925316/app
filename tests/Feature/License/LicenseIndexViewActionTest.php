<?php

use App\Models\License;

use function Pest\Laravel\actingAs;

it('licenses index keeps a single shared view action per row', function () {
    $admin = createAdmin();
    License::factory()->create();

    actingAs($admin)
        ->get(route('licenses.index'))
        ->assertSuccessful()
        ->assertSee('data-licenses-panel', false)
        // Full-width data table (V2 spec): no master-detail split markup.
        ->assertDontSee('data-license-split', false)
        ->assertDontSee('data-license-row', false)
        ->assertDontSee('split-view', false)
        // Key column carries the standard copy-to-clipboard affordance.
        ->assertSee('Copy full license key', false)
        ->assertSee('table-action table-action--primary', false)
        ->assertSee('aria-label="License row actions"', false)
        ->assertDontSee('table-action table-action--danger', false)
        ->assertDontSee('onsubmit="return confirm', false);
});

it('license show renders the full page without a partial-only fragment mode', function () {
    $admin = createAdmin();
    $license = License::factory()->create(['used_by' => $admin->id]);

    actingAs($admin)
        ->get(route('licenses.show', ['license' => $license, 'partial' => 1]))
        ->assertSuccessful()
        // The layout shell must be present even with ?partial=1: the
        // split-view fragment contract is gone.
        ->assertSee('<html', false)
        ->assertSee('data-page="licenses-show"', false);
});
