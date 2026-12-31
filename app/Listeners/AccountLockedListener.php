<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Support\SystemAlert;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountLockedListener
{
    /**
     * Notify the user that their account is locked.
     */
    public function handle(Lockout $event): void
    {
        $this->sendNotification($event->request);

        // Show this message on the login page.
        SystemAlert::warning(__('auth.locked'))->toSession();

        // Log out the user as a precaution because this request is used in several flows.
        Auth::logout();
    }

    /**
     * Send the user an account-locked notification.
     */
    protected function sendNotification(Request $request): void
    {
        $user = $request->user() ?? User::where('email', $request->email)->first();

        $user->sendUnlockNotification();
    }
}
