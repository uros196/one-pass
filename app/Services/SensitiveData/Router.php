<?php

declare(strict_types=1);

namespace App\Services\SensitiveData;

use App\Contracts\SensitiveData\Resolvers\DataFormRequest;
use App\Contracts\SensitiveData\Resolvers\DataModel;
use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Contracts\SensitiveData\Resolvers\DataResource;
use App\Services\SensitiveData\Resolvers\FormRequestResolver;
use App\Services\SensitiveData\Resolvers\ModelResolver;
use App\Services\SensitiveData\Resolvers\RegistrarResolver;
use App\Services\SensitiveData\Resolvers\ResourceResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class Router
{
    /**
     * Create a router for the current request.
     */
    public function __construct(protected Request $request) {}

    /**
     * Get the available sensitive data types.
     */
    public static function getAvailableTypes(): array
    {
        return array_keys(config('sensitive_data.connections'));
    }

    /**
     * Get the data type assigned to a model.
     */
    public static function getTypeByModel(object|string $model_name): ?string
    {
        if (is_object($model_name)) {
            $model_name = get_class($model_name);
        }

        return Arr::get(array_flip(array_map(function ($item) {
            return $item['model'];
        }, config('sensitive_data.connections'))), $model_name);
    }

    /**
     * Get the configuration for the requested data type.
     */
    public static function getConfigByType(string $type): array
    {
        return Arr::get(config("sensitive_data.connections"), $type, []);
    }

    /**
     * Resolve the form request for the current data type.
     */
    public static function resolveFormRequest(): DataFormRequest
    {
        return (new FormRequestResolver)->resolve();
    }

    /**
     * Resolve the resource for the current data type.
     */
    public static function resolveResource(): DataResource
    {
        return (new ResourceResolver)->resolve();
    }

    /**
     * Resolve the registrar for the current data type.
     */
    public static function resolveRegistrar(): DataRegistrar
    {
        return (new RegistrarResolver)->resolve();
    }

    /**
     * Resolve the model for the current data type.
     */
    public static function resolveModel(): DataModel
    {
        return (new ModelResolver)->resolve();
    }
}
