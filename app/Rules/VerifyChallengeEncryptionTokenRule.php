<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\EncryptionToken;
use App\Services\Encryption\Challenge\TokenFactory;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class VerifyChallengeEncryptionTokenRule implements ValidationRule
{
    /**
     * Create the validation rule for the current request.
     */
    public function __construct(protected Request $request) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!($encryptedToken = $this->getEncryptedToken())) {
            $fail(__('encryption.token.not_found'));
            return;
        }

        if (!TokenFactory::verify($encryptedToken, $value)) {
            // The submitted token is invalid.
            $fail(__('encryption.token.failed'));
            return;
        }

        if (TokenFactory::isExpired($encryptedToken)) {
            // Delete the token after it expires.
            $encryptedToken->delete();
            $fail(__('encryption.token.expired'));
        }
    }

    /**
     * Get the encrypted token from the database.
     */
    protected function getEncryptedToken(): ?EncryptionToken
    {
        // Reload the encryptionToken relation.
        $user = $this->request->user()->load('encryptionToken');

        return $user->encryptionToken;
    }
}
