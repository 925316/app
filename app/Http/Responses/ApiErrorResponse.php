<?php

namespace App\Http\Responses;

use App\Enums\ApiErrorCode;
use App\Services\CryptoService;
use Illuminate\Http\JsonResponse;
use Throwable;

/**
 * Renders the canonical client-API error envelope from outside the
 * controller layer (exception handler, middleware). Signs the null data
 * payload when signing keys are available; falls back to an unsigned
 * envelope so infrastructure failures never mask the real status.
 */
final class ApiErrorResponse
{
    public static function make(int $httpCode, ApiErrorCode $errorCode, string $message): JsonResponse
    {
        $payload = [
            'code' => $httpCode,
            'error_code' => $errorCode->value,
            'message' => $message,
            'data' => null,
        ];

        try {
            $cryptoService = app(CryptoService::class);

            $payload['signature'] = $cryptoService->signData($payload['data']);
            $payload['meta'] = [
                'signature' => [
                    'algorithm' => $cryptoService->algorithm(),
                    'key_id' => $cryptoService->keyId(),
                ],
            ];
        } catch (Throwable) {
            // Signing is best-effort for framework-level error responses.
        }

        return response()->json($payload, $httpCode);
    }
}
