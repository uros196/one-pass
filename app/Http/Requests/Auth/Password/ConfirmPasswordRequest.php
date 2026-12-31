<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth\Password;

use App\Http\Requests\Auth\LoginRequest;

class ConfirmPasswordRequest extends LoginRequest
{
    /**
     * Get the authenticated user's email and prepare it for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->user()->email,
        ]);
    }

    /**
     * Choose the field to which validation errors are attached.
     */
    protected function validationFieldName(): string
    {
        return 'password';
    }
}
