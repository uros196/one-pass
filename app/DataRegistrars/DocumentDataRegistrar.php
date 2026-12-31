<?php

declare(strict_types=1);

namespace App\DataRegistrars;

use App\Contracts\Models\DocumentDataContract;
use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Models\SensitiveDataConnection;
use App\Services\SensitiveData\Resolvers\InteractWithRequest;
use App\Services\SensitiveData\Router;
use App\Services\SensitiveData\Schedulers\IsAboutToExpire;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DocumentDataRegistrar implements DataRegistrar
{
    use InteractWithRequest;

    /**
     * Store document data in the database.
     */
    public function store(FormRequest $request): Model
    {
        $model    = $this->getDocModel();
        $relation = $model->relationName();
        $class    = get_class($model);

        $data = $class::create([
            ...$request->validated(),
            'type' => $class::documentType()
        ]);
        auth()->user()->{$relation}()->attach($data);

        return $data;
    }

    /**
     * Update existing document data.
     */
    public function update(FormRequest $request, Model $model): void
    {
        $model->update($request->validated());
    }

    /**
     * Get the user's document data.
     */
    public function list(): Collection|LengthAwarePaginator
    {
        return auth()->user()->{$this->getDocModel()->relationName()}
            // Load the relation that handles expiration dates.
            ->load('dataConnection.dataExpirationDate');
    }

    /**
     * Get an empty model for the current document type.
     * This model provides data specific to that type.
     */
    protected function getDocModel(): DocumentDataContract
    {
        $type = $this->getType();
        return new (Router::getConfigByType($type)['model']);
    }
}
