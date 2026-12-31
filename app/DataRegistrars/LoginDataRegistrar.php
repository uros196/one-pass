<?php

declare(strict_types=1);

namespace App\DataRegistrars;

use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Models\LoginData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LoginDataRegistrar implements DataRegistrar
{
    /**
     * Store login data in the database.
     */
    public function store(FormRequest $request): Model
    {
        $loginData = LoginData::create($request->validated());
        auth()->user()->loginData()->attach($loginData);

        return $loginData;
    }

    /**
     * Update existing login data.
     */
    public function update(FormRequest $request, Model $model): void
    {
        $model->update($request->validated());
    }

    /**
     * Get the user's login data.
     */
    public function list(): Collection|LengthAwarePaginator
    {
        return auth()->user()->loginData;
    }

}
