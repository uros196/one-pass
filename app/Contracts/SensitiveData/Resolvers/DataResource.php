<?php

namespace App\Contracts\SensitiveData\Resolvers;

use Illuminate\Http\Resources\Json\JsonResource;

interface DataResource
{
    /**
     * Get the bound JSON resource.
     */
    public function get(): JsonResource;
}
