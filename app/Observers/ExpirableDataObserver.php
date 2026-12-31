<?php

declare(strict_types=1);

namespace App\Observers;

use App\Contracts\SensitiveData\ExpirableDataContract;
use App\Services\SensitiveData\WatchExpirationTime;

class ExpirableDataObserver
{
    /**
     * Track the data's expiration date so the user can be notified before it expires.
     */
    public function updated(ExpirableDataContract $model): void
    {
        $watch = app(WatchExpirationTime::class);
        $watch($model);
    }
}
