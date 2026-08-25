<?php

use App\Enums\ApiErrorCode;

it('rate limits the client api after the per-minute budget', function () {
    foreach (range(1, 60) as $attempt) {
        $this->getJson('/api/update/check');
    }

    $this->getJson('/api/update/check')
        ->assertStatus(429)
        ->assertJsonPath('error_code', ApiErrorCode::RATE_LIMITED->value);
});
