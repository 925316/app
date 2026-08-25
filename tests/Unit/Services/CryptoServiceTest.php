<?php

use App\Services\CryptoService;
use Illuminate\Support\Facades\Config;

function tempSigningKeyPair(string $directory): array
{
    if (! is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    // Windows requires an explicit openssl.cnf for key generation.
    $configPath = base_path('config/openssl.cnf');

    $resource = openssl_pkey_new([
        'private_key_bits' => 2048,
        'private_key_type' => OPENSSL_KEYTYPE_RSA,
        'config' => $configPath,
    ]);

    openssl_pkey_export($resource, $privateKeyPem, null, ['config' => $configPath]);

    $details = openssl_pkey_get_details($resource);
    $publicKeyPem = (string) $details['key'];

    $privatePath = $directory.'/private.pem';
    $publicPath = $directory.'/public.pem';

    file_put_contents($privatePath, $privateKeyPem);
    file_put_contents($publicPath, $publicKeyPem);

    return [$privatePath, $publicPath];
}

it('canonicalizes payloads with recursively sorted keys', function () {
    $service = new CryptoService;

    expect($service->canonicalize([
        'z' => 1,
        'a' => ['y' => 2, 'b' => ['d' => 4, 'c' => 3]],
        'm' => ['ordered', 'list'],
    ]))->toBe('{"a":{"b":{"c":3,"d":4},"y":2},"m":["ordered","list"],"z":1}');
});

it('keeps unicode and slashes unescaped in canonical JSON', function () {
    $service = new CryptoService;

    expect($service->canonicalize(['name' => '许可证/版本']))
        ->toBe('{"name":"许可证/版本"}');
});

it('signs data with the configured private key and verifies against the public key', function () {
    [$privatePath, $publicPath] = tempSigningKeyPair(sys_get_temp_dir().'/crypto-test-'.uniqid());

    Config::set('services.api_signing.private_key_path', $privatePath);
    Config::set('services.api_signing.key_id', 'test-key');

    $service = new CryptoService;
    $signature = $service->signData(['status' => 'active']);

    expect(base64_decode($signature))->not->toBeFalse()
        ->and($service->algorithm())->toBe('RSA-2048-SHA256')
        ->and($service->keyId())->toBe('test-key');

    // Verify the signature against the canonical payload with the public key.
    $canonical = '{"status":"active"}';
    $verified = openssl_verify(
        $canonical,
        base64_decode($signature),
        file_get_contents($publicPath),
        OPENSSL_ALGO_SHA256
    );

    expect($verified)->toBe(1);
});

it('rejects tampered payloads during verification', function () {
    [$privatePath, $publicPath] = tempSigningKeyPair(sys_get_temp_dir().'/crypto-test-'.uniqid());

    Config::set('services.api_signing.private_key_path', $privatePath);

    $service = new CryptoService;
    $signature = $service->signData(['status' => 'active']);

    $tampered = openssl_verify(
        '{"status":"revoked"}',
        base64_decode($signature),
        file_get_contents($publicPath),
        OPENSSL_ALGO_SHA256
    );

    expect($tampered)->toBe(0);
});

it('throws when no private key path is configured', function () {
    Config::set('services.api_signing.private_key_path', null);

    (new CryptoService)->signData([]);
})->throws(RuntimeException::class, 'API signing private key path is not configured.');
