<?php

declare(strict_types=1);

namespace App\Services\SensitiveData;

use App\Contracts\SensitiveData\ExpirableDataContract;
use Illuminate\Support\Carbon;

class WatchExpirationTime
{
    /**
     * Track the data's expiration date so the user can be notified before it expires.
     */
    public function __invoke(ExpirableDataContract $model): void
    {
        $date = $model->dataExpiresAt();

        // Skip tracking when no expiration date is provided.
        if (is_null($date)) {
            return;
        }

        // Convert string dates to Carbon for consistent date handling.
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        $model->dataConnection->dataExpirationDate()->updateOrCreate([], [
            'expires_at' => $date,
        ]);
    }

}
