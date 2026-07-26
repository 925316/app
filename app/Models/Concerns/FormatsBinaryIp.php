<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * IP columns are stored as BINARY(16) (inet_pton) to support both
 * IPv4 and IPv6. This trait provides the shared accessor.
 */
trait FormatsBinaryIp
{
    protected function binaryIpAttribute(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? inet_ntop($value) : null,
            set: fn (?string $value) => $value ? inet_pton($value) : null,
        );
    }
}
