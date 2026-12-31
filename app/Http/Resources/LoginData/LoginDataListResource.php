<?php

declare(strict_types=1);

namespace App\Http\Resources\LoginData;

use App\Models\LoginData;
use App\Services\SensitiveData\Router;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin LoginData */
class LoginDataListResource extends JsonResource
{
    /**
     * Transform the resource into an array for a listing.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => Router::getTypeByModel(LoginData::class),
            'name' => $this->name,
            'username' => $this->username,
            'url' => $this->url,
            // TODO: Add the website favicon URL.
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
