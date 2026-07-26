<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCode;
use Exception;

/**
 * A client API failure with a fixed HTTP status and machine error code.
 *
 * Thrown by ClientSessionGuard and caught in the client API controllers,
 * which convert it into a signed error response. Messages here are
 * intentionally vague for license-related failures (see docs: error
 * blurring policy).
 */
class ClientApiException extends Exception
{
    public function __construct(
        public readonly int $httpCode,
        public readonly ApiErrorCode $errorCode,
        string $message,
    ) {
        parent::__construct($message);
    }

    public static function authRequired(): self
    {
        return new self(401, ApiErrorCode::AUTH_REQUIRED, 'Authentication required.');
    }

    public static function timestampOutOfWindow(): self
    {
        return new self(422, ApiErrorCode::TIMESTAMP_OUT_OF_WINDOW, 'Timestamp is out of allowed window.');
    }

    public static function nonceReplay(): self
    {
        return new self(409, ApiErrorCode::NONCE_REPLAY, 'Nonce has already been used.');
    }

    public static function deviceMismatch(): self
    {
        return new self(422, ApiErrorCode::DEVICE_MISMATCH, 'Device does not match bound device.');
    }

    public static function licenseInvalid(): self
    {
        return new self(422, ApiErrorCode::LICENSE_INVALID, 'License key is invalid.');
    }

    public static function licenseIneffective(): self
    {
        return new self(403, ApiErrorCode::LICENSE_INEFFECTIVE, 'License is not effective.');
    }
}
