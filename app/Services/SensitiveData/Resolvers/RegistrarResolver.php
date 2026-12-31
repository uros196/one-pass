<?php

declare(strict_types=1);

namespace App\Services\SensitiveData\Resolvers;

use App\Contracts\Models\HasSensitiveData;
use App\Contracts\SensitiveData\Resolvers\DataRegistrar;

class RegistrarResolver
{
    use InteractWithRequest;

    /**
     * Get the registrar for the current data type.
     */
    public function resolve(): DataRegistrar
    {
        return app($this->model()->dataRegistrar());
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
