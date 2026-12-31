<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Http\Requests\Auth\Password\NewPasswordRequest;
use App\Http\Requests\Auth\Password\UpdatePasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasswordService
{
    /**
     * Update the user's password.
     */
    public function update(UpdatePasswordRequest $request): User
    {
        $request->user()->update($request->only('password'));

        return $request->user();
    }

    /**
     * Reset the user's password.
     */
    public function new(NewPasswordRequest $request): mixed
    {
        // Reset the password with the supplied token and update the user model on success.
        return \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => $request->password,
                    'remember_token' => Str::random(60),
                ])->save();

                // Dispatch the password reset event.
                event(new PasswordReset($user));
            }
        );
    }

    /**
     * Determine whether the user must confirm their password to access the protected area.
     */
    public function shouldConfirm(Request $request, ?int $passwordTimeoutSeconds = null): bool
    {
        $confirmedAt = time() - $request->session()->get('auth.password_confirmed_at', 0);

        return $confirmedAt > ($passwordTimeoutSeconds ?? config('auth.password_timeout'));
    }
}
