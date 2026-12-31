<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData\Resolvers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface DataRegistrar
{
    /**
     * Store sensitive data in the database.
     */
    public function store(FormRequest $request): Model;

    /**
     * Update existing sensitive data.
     */
    public function update(FormRequest $request, Model $model): void;

    /**
     * List the user's sensitive data.
     */
    public function list(): Collection|LengthAwarePaginator;
}
