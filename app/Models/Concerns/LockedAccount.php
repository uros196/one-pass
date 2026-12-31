<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Notifications\AccountLockedNotification;
use Illuminate\Database\Eloquent\Builder;

trait LockedAccount
{
    /**
     * Send the user an account-locked notification with a link to unlock the account.
     */
    public function sendUnlockNotification(): void
    {
        $this->notify(new AccountLockedNotification);
    }

    /**
     * Add the `is_locked = true` condition.
     */
    public function scopeLocked(Builder $builder): void
    {
        $builder->where('is_locked', true);
    }

    /**
     * Check whether the account with this email address is locked.
     */
    public function scopeIsAccountLocked(Builder $builder, string $email): bool
    {
        return (bool) ($builder->where('email', $email)->first()?->is_locked ?? false);
    }

    /**
     * Check whether the current account is locked.
     */
    public function isLocked(): bool
    {
        return $this->is_locked;
    }

    /**
     * Lock the account.
     */
    public function markAsLocked(): bool
    {
        return $this->forceFill(['is_locked' => true])->save();
    }

    /**
     * Unlock the account.
     */
    public function unlockAccount(): bool
    {
        return $this->forceFill(['is_locked' => false])->save();
    }
}
