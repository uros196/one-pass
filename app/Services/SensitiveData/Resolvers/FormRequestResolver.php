<?php

declare(strict_types=1);

namespace App\Services\SensitiveData\Resolvers;

use App\Contracts\Models\HasSensitiveData;
use App\Contracts\SensitiveData\Resolvers\DataFormRequest;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Foundation\Http\FormRequest;

class FormRequestResolver implements DataFormRequest
{
    use InteractWithRequest;

    /**
     * The resolved form request.
     */
    protected FormRequest $resolvedRequest;

    /**
     * Get the resolved form request.
     */
    public function get(): FormRequest
    {
        return $this->resolvedRequest;
    }

    /**
     * Resolve the form request for the current data type.
     *
     * @return $this
     * @throws BindingResolutionException
     */
    public function resolve(): self
    {
        $form_request_class = is_array($data = $this->model()->dataFormRequest())
            ? $data[$this->currentRouteAction()]
            : $data;

        $this->resolvedRequest = app()->make($form_request_class);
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
