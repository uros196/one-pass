<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Services\Encryption\Basic\BasicSignature;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for the request.
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Authenticate the user after validation succeeds.
     */
    protected function passedValidation(): void
    {
        $this->authenticate();

        // Set the key for the basic encryption system.
        BasicSignature::set($this);
    }

    /**
     * Attempt to authenticate the request's credentials.
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        if ($this->isAccountLocked() && !$this->proceedEvenIfLocked()) {
            $this->failed(__('auth.locked'));
        }

        if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {

            // Record a failed login attempt.
            RateLimiter::hit($this->throttleKey());
            $this->failedAttempt();

            $this->failed(__('auth.failed'));
        }

        RateLimiter::clear($this->throttleKey());

        $this->regenerateSession();
    }

    /**
     * Handle a failed login attempt and lock the account when attempts are exhausted.
     *
     * @throws ValidationException
     */
    protected function failedAttempt(): void
    {
        $attempt = config('auth.password_confirmation_attempts');
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), $attempt)) {
            return;
        }

        if (
            // If the account is already locked, do not take any action.
            !$this->isAccountLocked()
            // Mark the user's account as locked.
            && User::where('email', $this->validated('email'))->first()?->markAsLocked()
        ) {
            event(new Lockout($this));

            // Clear the rate limiter when an account is locked so the user can confirm their password without waiting.
            RateLimiter::clear($this->throttleKey());

            $this->throwValidationError(['account' => __('auth.locked')]);
        }
        // Return a rate-limit error when the account was not newly locked.
        else {
            $seconds = RateLimiter::availableIn($this->throttleKey());

            $this->failed(
                trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            );
        }

    }

    /**
     * Regenerate the session.
     */
    protected function regenerateSession(): void
    {
        $this->session()->regenerate();

        // Mark the password as confirmed so the user can immediately access sensitive parts of the application.
        Session::passwordConfirmed();
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) .'|'. $this->ip());
    }

    /**
     * Check whether the account is locked.
     */
    protected function isAccountLocked(): bool
    {
        return User::isAccountLocked($this->validated('email'));
    }

    /**
     * Determine whether authentication should continue when the account is locked.
     * By default, authentication stops and reports an error.
     */
    protected function proceedEvenIfLocked(): bool
    {
        return false;
    }

    /**
     * Raise a validation error.
     *
     * @throws ValidationException
     */
    protected function failed(string $message): void
    {
        $this->throwValidationError([
            $this->validationFieldName() => $message,
        ]);
    }

    /**
     * Get the field name for the validation error.
     */
    protected function validationFieldName(): string
    {
        return 'email';
    }

    /**
     * Throw a validation exception.
     */
    protected function throwValidationError(array $messages): void
    {
        throw ValidationException::withMessages($messages);
    }
}
