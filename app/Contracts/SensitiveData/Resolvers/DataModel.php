<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData\Resolvers;

use Illuminate\Database\Eloquent\Model;

interface DataModel
{
    /**
     * Get the bound model.
     */
    public function get(): Model;
}
