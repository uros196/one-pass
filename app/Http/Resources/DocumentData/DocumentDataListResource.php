<?php

declare(strict_types=1);

namespace App\Http\Resources\DocumentData;

use App\Models\IdCardDocument;
use App\Services\SensitiveData\Router;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin IdCardDocument */
class DocumentDataListResource extends JsonResource
{
    /**
     * Transform resource into an array.
     *
     * Used for listing.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => Router::getTypeByModel(get_class($this->resource)),
            'name' => $this->name,
            'is_expiring_soon' => $this->dataConnection->dataExpirationDate->is_expiring_soon
        ];
    }
}
