<?php

declare(strict_types=1);

namespace App\Services\SensitiveData\Resolvers;

use App\Contracts\Models\HasSensitiveData;
use App\Contracts\SensitiveData\Resolvers\DataModel;
use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Contracts\SensitiveData\Resolvers\DataResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ResourceResolver implements DataResource
{
    use InteractWithRequest;

    /**
     * The resolved JSON resource.
     */
    protected JsonResource $resource;

    /**
     * Get the resolved resource for the data type.
     */
    public function get(): JsonResource
    {
        return $this->resource;
    }

    /**
     * Resolve the resource for the current data type.
     *
     * @return $this
     */
    public function resolve(): self
    {
        $resource_class = is_array($data = $this->model()->dataResource())
            ? $data[$this->currentRouteAction()]
            : $data;

        $this->resource = match ($this->currentRouteAction()) {
            'index' => $resource_class::collection(app(DataRegistrar::class)->list()),
            'show', 'edit' => $resource_class::make(app(DataModel::class)->get())
        };

        return $this;
    }

    /**
     * Get the model implementing HasSensitiveData.
     */
    protected function model(): HasSensitiveData
    {
        $type = $this->getType();
        return new (config("sensitive_data.connections.{$type}.model"));
    }
}
