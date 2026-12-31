<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class VerifyMasterPasswordRule implements ValidationRule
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
        $attempt = Auth::attempt([
            'email'     => $this->request->user()->email,
            'password'  => $value
        ]);

        if (!$attempt) {
            // Record a failed login attempt.
            RateLimiter::hit($this->throttleKey());
            $this->failedAttempt($fail);

            $fail(__('auth.password'));
        }
        else {
            RateLimiter::clear($this->throttleKey());
        }
    }

    /**
     * Handle a failed password attempt and lock the account when attempts are exhausted.
     */
    protected function failedAttempt(Closure $fail): void
    {
        $attempt = config('auth.password_confirmation_attempts');
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), $attempt)) {
            return;
        }

        // Mark the user's account as locked.
        $this->request->user()->markAsLocked();

        event(new Lockout($this->request));

        // Clear the rate limiter after locking the account so the user can retry immediately.
        RateLimiter::clear($this->throttleKey());

        $fail(__('auth.locked'));
    }

    /**
     * Get the rate-limiting key for the request.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->request->user()->email) .'|'. $this->request->ip() .'|master-password-validation'
        );
    }
}
