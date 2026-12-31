<?php

declare(strict_types=1);

namespace App\Http\Resources\BankCardData;

use App\Models\BankCardData;
use App\Services\SensitiveData\Router;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin BankCardData */
class BankCardDataListResource extends JsonResource
{
    /**
     * Transform the resource into an array for a listing.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => Router::getTypeByModel(BankCardData::class),
            'name' => $this->name,
            'number' => $this->card_hidden_number,
            'expire_date' => $this->expire_date?->format('m/y'),
            'holder_name' => $this->holder_name,
            'is_expiring_soon' => $this->dataConnection->dataExpirationDate->is_expiring_soon

            // TODO: Include the card type and image.
        ];
    }
}
