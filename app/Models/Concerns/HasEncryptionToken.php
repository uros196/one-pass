<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Http\Requests\Encryption\ChallengeSignatureRequest;
use App\Models\EncryptionToken;
use App\Services\Encryption\Challenge\ChallengeSignature;
use App\Services\Encryption\Challenge\TokenFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

trait HasEncryptionToken
{
    /**
     * Get the encryption token for the current session.
     */
    public function encryptionToken(): HasOne
    {
        return $this->hasOne(EncryptionToken::class)
            ->where('session_id', $this->sessionForeignKey());
    }

    /**
     * Create the encryption token.
     * This token is used to encrypt and decrypt the challenge signature.
     *
     * This short-lived token lets users unlock encrypted data without entering the master password each time.
     */
    public function createToken(ChallengeSignatureRequest $request): string
    {
        // Delete any existing token whenever a new one is requested.
        $this->encryptionToken?->delete();

        $token = $this->generateTokenString();

        $model = $this->encryptionToken()->create([
            'token'      => TokenFactory::create($token),
            'signature'  => 'signature is preparing...',
            'session_id' => $this->sessionForeignKey(),

            // TODO: read this from the user's config
            'expires_at' => now()->addMinutes(config('auth.encryption_token.expire'))
        ]);

        // Add the created token to the request and enable full validation.
        request()->merge([
            'encryption_token'  => $token,
            'validate_all'      => true
        ]);

        // Use the updated request, including the token, to encrypt the challenge signature.
        $model->forceFill([
            'signature' => app(ChallengeSignature::class)->encrypt(),
        ])->save();

        return $token;
    }

    /**
     * Generate a token string.
     */
    public function generateTokenString(): string
    {
        return sprintf(
            '%s-%s-%s',
            session()->id(), Str::random(40), hash('crc32b', $this->email)
        );
    }

    /**
     * Generate the session foreign key.
     */
    protected function sessionForeignKey(): string
    {
        $name = '_sessionForeignKey';

        if (!session()->has($name)) {
            session()->put($name, Str::random(40));
        }

        return session()->get($name);
    }

    /**
     * Regenerate the foreign key for the existing encryption token.
     */
    public function regenerateTokenForeignKey(): void
    {
        // Load the relation if it is not already loaded.
        if (!$this->relationLoaded('encryptionToken')) {
            $this->load('encryptionToken');
        }

        // Clear the previous value.
        session()->forget('_sessionForeignKey');

        $this->encryptionToken?->forceFill([
            'session_id' => $this->sessionForeignKey(),
        ])->save();
    }
}
