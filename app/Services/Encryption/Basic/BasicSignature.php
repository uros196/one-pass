<?php

declare(strict_types=1);

namespace App\Services\Encryption\Basic;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

/**
 * Class for creating and retrieving an encryption key that will be used in a Basic Encryption system.
 * Its combine a raw user's 'Master Password' and encryption public key which is
 * unique by the user (key made in the registration process).
 * Such a key will be stored in the session for easier use.
 * Basis Encryption system is used for encryption less sensitive data such as email, usernames, etc.
 */
class BasicSignature
{
    protected const SESSION_KEY = '_basicEncryptionKey';

    /**
     * Get the key used for basic encryption and decryption.
     *
     * @throws \Psr\Container\ContainerExceptionInterface
     * @throws \Psr\Container\NotFoundExceptionInterface
     */
    public static function get(): string|JsonResponse|RedirectResponse
    {
        if (!session()->has(self::SESSION_KEY)) {
            return request()->expectsJson()
                ? response()->json(['message' => __('encryption.password_confirmation'), 423])
                : redirect()->guest(route('password.confirm'));
        }

        return session()->get(self::SESSION_KEY);
    }

    /**
     * Set the key used for basic encryption and decryption.
     */
    public static function set(LoginRequest $request): void
    {
        session()->put(
            self::SESSION_KEY,
            self::make($request->user(), $request->validated('password'))
        );
    }

    /**
     * Derive the basic encryption key from the user's master password and ID.
     */
    protected static function make(User $user, #[\SensitiveParameter] string $master_password): string
    {
        // Derive a signature from the user's master password and ID.
        $signature = hash('sha256', sprintf('%s.$1gN.%s', $master_password, $user->id));
        return Str::substr($signature, 0, 32);
    }
}
