<?php

use App\Enums\ApiErrorCode;
use App\Services\CryptoService;

beforeEach(function () {
    app()->instance(CryptoService::class, new class extends CryptoService
    {
        public function signData(mixed $data): string
        {
            return 'signed-envelope-data';
        }
    });
});

it('renders the canonical envelope for unknown api routes', function () {
    $response = $this->getJson('/api/does-not-exist');

    $response->assertNotFound()
        ->assertJsonPath('code', 404)
        ->assertJsonPath('error_code', ApiErrorCode::NOT_FOUND->value)
        ->assertJsonPath('data', null)
        ->assertJsonStructure(['signature', 'meta' => ['signature' => ['algorithm', 'key_id']]]);
});
