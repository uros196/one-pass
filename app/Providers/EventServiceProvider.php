<?php

declare(strict_types=1);

namespace App\Providers;

use App\Listeners\AccountLockedListener;
use App\Listeners\CreateEncryptionKeyListener;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected array $listen = [
        // Handle user registration.
        Registered::class => [
            SendEmailVerificationNotification::class,
            CreateEncryptionKeyListener::class
        ],
        // Handle account verification.
        Verified::class => [

        ],
        // Handle password reset events.
        PasswordReset::class => [
            // TODO: Create a new key and re-encrypt the user's data.
        ],
        // Handle lockout events.
        Lockout::class => [
            AccountLockedListener::class
        ]
    ];

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
