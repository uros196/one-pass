<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Http\Requests\Auth\Password\NewPasswordRequest;
use App\Http\Requests\Auth\Password\UpdatePasswordRequest;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\User;

class AuthenticationService
{
    /**
     * Create the authentication service.
     */
    public function __construct(
        protected RegistrationService $registration,
        protected PasswordService $password
    )
    {

    }

    /**
     * Register a user.
     */
    public function register(RegistrationRequest $request): User
    {
        return ($this->registration)($request);
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(UpdatePasswordRequest $request): User
    {
        return $this->password->update($request);
    }

    /**
     * Set the user's password.
     */
    public function newPassword(NewPasswordRequest $request): mixed
    {
        return $this->password->new($request);
    }
}
