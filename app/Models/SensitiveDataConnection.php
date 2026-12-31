<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\SensitiveData\ExpirableDataContract;
use App\Services\SensitiveData\WatchExpirationTime;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphPivot;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SensitiveDataConnection extends MorphPivot
{
    /**
     * The table associated with the model.
     *
     * @var string|null
     */
    protected $table = 'sensitive_data_connections';

    /**
     * Get the user associated with the model.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related sensitive data.
     */
    public function connectable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the expiration record for this connection.
     */
    public function dataExpirationDate(): HasOne
    {
        return $this->hasOne(DataExpirationTime::class, 'sensitive_data_connection_id');
    }

    /**
     * Perform any actions required after the model boots.
     */
    protected static function booted(): void
    {
        // Listen for the model's created event.
        self::created(function (SensitiveDataConnection $model) {

            // If the data model implements ExpirableDataContract, track it so the user can be notified when it expires.
            if ($model->connectable instanceof ExpirableDataContract) {
                $watch = app(WatchExpirationTime::class);
                $watch($model->connectable);
            }

        });
    }
}
