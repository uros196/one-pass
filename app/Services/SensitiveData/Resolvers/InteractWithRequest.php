<?php

declare(strict_types=1);

namespace App\Services\SensitiveData\Resolvers;

use Illuminate\Http\Request;

trait InteractWithRequest
{
    /**
     * The current request.
     */
    protected ?Request $request = null;

    /**
     * Check whether the current request is a store action.
     */
    protected function isStore(): bool
    {
        return $this->request()->isMethod('POST')
            && $this->currentRouteAction() === 'store';
    }

    /**
     * Check whether the current request is an update action.
     */
    protected function isUpdate(): bool
    {
        return $this->request()->isMethod('PATCH')
            && $this->currentRouteAction() === 'update';
    }

    /**
     * Get the current route action.
     */
    protected function currentRouteAction(): string
    {
        return $this->request()->route()->getActionMethod();
    }

    /**
     * Get the data type.
     */
    protected function getType(): string
    {
        return $this->request()->route()->parameter('type');
    }

    /**
     * Get the data ID.
     */
    protected function getId(): string|null
    {
        return $this->request()->input('id');
    }

    /**
     * Get the current request.
     */
    protected function request(): Request
    {
        if (is_null($this->request)) {
            $this->request = request();
        }

        return $this->request;
    }
}
