<?php

declare(strict_types=1);

namespace App\Services\Encryption\Challenge;

use App\Models\EncryptionToken;

class TokenFactory
{
    /**
     * Verify that the token matches the stored value.
     */
    public static function verify(EncryptionToken $model, string $token): bool
    {
        return hash_equals($model->token, self::create($token));
    }

    /**
     * Check whether the token has expired.
     */
    public static function isExpired(EncryptionToken $model): bool
    {
        return $model->expires_at->isPast();
    }

    /**
     * Extend the token's lifetime.
     *
     * @deprecated The token now has a fixed lifetime.
     */
    public static function extendTokenLife(EncryptionToken $model): void
    {
        $model->forceFill([
            'last_used_at' => now(),
            'expires_at'   => now()->addMinutes(config('auth.encryption_token.expire')),
        ])->save();
    }

    /**
     * Update when the token was last used.
     */
    public static function lastUsed(EncryptionToken $model): void
    {
        $model->forceFill([
            'last_used_at' => now()
        ])->save();
    }

    /**
     * Create the token hash stored in the database.
     */
    public static function create(string $token): string
    {
        return hash('sha256', self::salt($token));
    }

    /**
     * Include the request IP in the token salt to restrict it to that IP.
     */
    public static function salt(string $token): string
    {
        $salted_token = "$token|". hash('crc32b', request()->ip());

        return hash('sha512', $salted_token);
    }
}
