<?php

declare(strict_types=1);

namespace App\Services\Encryption\Challenge;

use App\Http\Requests\Encryption\ChallengeSignatureRequest;
use App\Models\User;
use App\Services\Encryption\EncryptionKey;
use Illuminate\Encryption\Encrypter;

/**
 * 'Master Password' is a thing that only a user knows.
 * We're using a 'Master Password' for making a 'Challenge Signature'.
 * And a 'Challenge Signature' is a key factor for making 'Encryption Key' that is used for encrypt/decrypt sensitive data.
 */
class ChallengeSignature
{
    /**
     * Use the validated request to access the required data.
     */
    public function __construct(protected ChallengeSignatureRequest $request)
    {
        // Validate the request if it was created manually or has not yet been validated.
        if (empty($this->request->validated())) {
            $this->request->validateResolved();
        }
    }

    /**
     * The current challenge signature.
     */
    protected static ?string $challenge_signature = null;

    /**
     * Derive a challenge signature from the master password and user ID.
     */
    public static function make(string $master_password, User $user): string
    {
        return hash_hkdf(
            algo: 'sha512',
            key: $master_password,
            length: 64,
            salt: hash('crc32b', $user->id)
        );
    }

    /**
     * Set the challenge signature.
     */
    public static function set(string $challenge_signature): void
    {
        if (!self::exists()) {
            self::$challenge_signature = $challenge_signature;
        }
    }

    /**
     * Get the current challenge signature.
     */
    public static function get(): string|null
    {
        return self::$challenge_signature;
    }

    /**
     * Check whether a challenge signature has been set.
     */
    public static function exists(): bool
    {
        return !is_null(self::$challenge_signature);
    }

    /**
     * Encrypt the challenge signature.
     */
    public function encrypt(): string
    {
        return $this->encrypter()->encrypt(
            self::make($this->request->validated('master_password'), $this->request->user())
        );
    }

    /**
     * Decrypt the challenge signature with the supplied encryption token.
     */
    public function decrypt(): string
    {
        $master_key = $this->encrypter()->decrypt(
            $this->request->user()->encryptionToken->signature
        );

        self::set($master_key);
        return $master_key;
    }

    /**
     * Get the key used to encrypt or decrypt the stored challenge signature.
     */
    protected function getEncryptionKey(): EncryptionKey
    {
        // Bind the token to the request IP before deriving the encryption key.
        $public_key = TokenFactory::salt(
             $this->request->validated('encryption_token')
        );

        return EncryptionKey::makeFrom($public_key);
    }

    /**
     * Get the encrypter configured for challenge signatures.
     */
    protected function encrypter(): Encrypter
    {
        return new Encrypter(
            $this->getEncryptionKey()->setLength(32)->generate(),
            config('app.cipher')
        );
    }
}
