<?php

declare(strict_types=1);

namespace App\DataRegistrars;

use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Models\NoteData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class NoteDataRegistrar implements DataRegistrar
{
    /**
     * Store note data in the database.
     */
    public function store(FormRequest $request): Model
    {
        $noteData = NoteData::create($request->validated());
        auth()->user()->noteData()->attach($noteData);

        return $noteData;
    }

    /**
     * Update existing note data.
     */
    public function update(FormRequest $request, Model $model): void
    {
        $model->update($request->validated());
    }

    /**
     * Get the user's note data.
     */
    public function list(): Collection|LengthAwarePaginator
    {
        return auth()->user()->noteData;
    }

}
