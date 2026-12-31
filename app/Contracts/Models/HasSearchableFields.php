<?php

declare(strict_types=1);

namespace App\Contracts\Models;

use Illuminate\Http\Resources\Json\JsonResource;

interface HasSearchableFields
{
    /**
     * Define the searchable field or fields.
     */
    public function fields(): array|string;

    /**
     * Define the search response structure.
     */
    public function searchResponse(): JsonResource;
}
