<?php

declare(strict_types=1);

namespace App\Services\SensitiveData\Resolvers;

use App\Contracts\SensitiveData\Resolvers\DataModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ModelResolver implements DataModel
{
    use InteractWithRequest;

    /**
     * The resolved model.
     */
    protected Model $model;

    /**
     * Get the resolved model.
     */
    public function get(): Model
    {
        return $this->model;
    }

    /**
     * Resolve an empty model or the model containing the requested data, depending on the action.
     *
     * @throws ModelNotFoundException
     */
    public function resolve(): self
    {
        $type  = $this->getType();
        $model = config("sensitive_data.connections.{$type}.model");

        $this->model = ($id = $this->getId())
            ? $model::findOrFail($id)
            : new $model;

        return $this;
    }
}
