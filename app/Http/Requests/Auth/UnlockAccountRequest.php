<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Traits\AuthorizeUnlockRequest;

class UnlockAccountRequest extends LoginRequest
{
    use AuthorizeUnlockRequest;

    /**
     * We use this request to validate user's password before unlock the account.
     * So basically we need the all functionalities form 'LoginRequest' because
     * we need to validate the user and login in on successful.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->decryptEmail()
        ]);
    }

    /**
     * Proceed with credential verification even if the account is locked.
     */
    protected function proceedEvenIfLocked(): bool
    {
        return true;
    }

    /**
     * Choose the field to which validation errors are attached.
     */
    protected function validationFieldName(): string
    {
        return 'password';
    }
}
