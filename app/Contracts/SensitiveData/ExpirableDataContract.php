<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData;

use App\Models\SensitiveDataConnection;
use DateTime;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * @property SensitiveDataConnection $dataConnection
 */
interface ExpirableDataContract
{
    /**
     * Define when the data expires.
     */
    public function dataExpiresAt(): DateTime|string|null;

    /**
     * Define an object that will provide the data for expiration notification.
     * The data must be visible (unencrypted).
     */
    public function expireNotificationDataProvider(): ExpirableNotificationContract;

    /**
     * Define a relation to the data connection model.
     */
    public function dataConnection(): MorphOne;
}
