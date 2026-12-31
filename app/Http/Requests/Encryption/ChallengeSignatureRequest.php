<?php

declare(strict_types=1);

namespace App\Http\Requests\Encryption;

use App\Rules\VerifyChallengeEncryptionTokenRule;
use App\Rules\VerifyMasterPasswordRule;
use App\Services\Encryption\Challenge\TokenFactory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\ExcludeIf;

/**
 * This request is using for validating 'Master Password' or validating
 * token that will decrypt 'Challenge Signature'.
 *
 * The 'Master Password' is a part of the 'Challenge Signature', and 'Challenge Signature' is used
 * alongside 'Encryption Public Key' for making a final 'Encryption Key'.
 * 'Encryption Key' is the most important part of the 'sensitive data encrypting' system.
 * It is used as a key while encrypting/decrypting user's sensitive data.
 *
 * This request validates data needs for a challenge encryption system.
 */
class ChallengeSignatureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'validate_all' => 'boolean',

            // Required when generating an encryption token.
            'master_password' => [
                // Exclude this field when the request includes an encryption token and validate_all is false.
                $this->excludeWith('encryption_token'),
                'required',
                new VerifyMasterPasswordRule($this)
            ],

            // Required when decrypting a challenge signature.
            'encryption_token' => [
                // Exclude this field when the request includes a master password and validate_all is false.
                $this->excludeWith('master_password'),
                'required',
                new VerifyChallengeEncryptionTokenRule($this)
            ],
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Merge the optional encryption token header into the request for validation.
        if ($token = $this->header('X-ENCRYPT-TOKEN')) {
            $this->merge([
                'encryption_token' => $token
            ]);
        }

        // this request will validate only one attribute,
        // but there is a need to validate both fields in a certain situation
        // if you want that, your request should have 'validate_all' attribute set to 'true'
        if (!$this->has('validate_all')) {
            $this->merge([
                // default value if such an attribute is not present in the request
                'validate_all' => false
            ]);
        }
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        // Record when the token was last used after validation succeeds.
        if ($this->validated('encryption_token', false)) {
            TokenFactory::lastUsed($this->user()->encryptionToken);
        }
    }

    /**
     * Determine whether to exclude an attribute from validation.
     */
    protected function excludeWith(string $attribute): ExcludeIf
    {
        return Rule::excludeIf(function () use ($attribute) {
            return $this->has($attribute) && !$this->boolean('validate_all');
        });
    }
}
