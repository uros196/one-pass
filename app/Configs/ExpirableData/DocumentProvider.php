<?php

declare(strict_types=1);

namespace App\Configs\ExpirableData;

use App\Contracts\SensitiveData\ExpirableNotificationContract;
use App\Models\Concerns\HasDocumentData;
use App\Services\SensitiveData\Router;
use Illuminate\Database\Eloquent\Model;

class DocumentProvider implements ExpirableNotificationContract
{
    /**
     * Accept document models that share the same table.
     *
     * @throws \Exception
     */
    public function __construct(protected Model $model)
    {
        if (!in_array(HasDocumentData::class, class_uses_recursive($this->model))) {
            throw new \Exception('Class '. get_class($this->model) .' must use '. HasDocumentData::class .' trait');
        }
    }

    /**
     * Get the icon to display.
     */
    public function icon(): string
    {
        // TODO: use doc type to provide different icons
        return '';
    }

    /**
     * Get the name to display.
     */
    public function name(): string
    {
        return $this->model->name;
    }

    /**
     * Get the link to edit or view the data.
     */
    public function link(): string
    {
        return route('sensitive-data.show', [
            'type' => Router::getTypeByModel($this->model),
            'id' => $this->model->id,
        ]);
    }
}
