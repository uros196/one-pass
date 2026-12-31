<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class RegistrationService
{
    /**
     * Register a user.
     */
    public function __invoke(RegistrationRequest $request): User
    {
        $user = User::create($request->validated());

        // Dispatch the registration event.
        event(new Registered($user));

        Auth::login($user);

        return $user;
    }

}
