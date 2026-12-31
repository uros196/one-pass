<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\SensitiveDataConnection;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasMorphedUser
{
    /**
     * Get the related user through the polymorphic relationship.
     */
    public function user(): MorphToMany
    {
        return $this->morphToMany(User::class, 'connectable', 'sensitive_data_connections');
    }

    /**
     * Get the polymorphic relation to the connections table.
     */
    public function dataConnection(): MorphOne
    {
        return $this->morphOne(SensitiveDataConnection::class, 'connectable');
    }
}
