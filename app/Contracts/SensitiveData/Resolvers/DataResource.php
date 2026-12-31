<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData\Resolvers;

use Illuminate\Http\Resources\Json\JsonResource;

interface DataResource
{
    /**
     * Get the bound JSON resource.
     */
    public function get(): JsonResource;
}
