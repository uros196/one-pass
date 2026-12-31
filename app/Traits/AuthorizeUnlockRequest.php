<?php

declare(strict_types=1);

namespace App\Traits;

trait AuthorizeUnlockRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        try {
            $this->decryptEmail();
            return true;
        }
        // An exception means that the encrypted value is invalid.
        catch (\Exception|\Throwable $exception) {
            return false;
        }
    }

    /**
     * Decrypt the email address for later use.
     */
    public function decryptEmail(): string
    {
        return decrypt($this->hash);
    }
}
