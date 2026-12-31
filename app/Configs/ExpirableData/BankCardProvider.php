<?php

declare(strict_types=1);

namespace App\Configs\ExpirableData;

use App\Contracts\SensitiveData\ExpirableNotificationContract;
use App\Models\BankCardData;
use App\Services\SensitiveData\Router;

class BankCardProvider implements ExpirableNotificationContract
{
    public function __construct(protected BankCardData $model) {}

    /**
     * Get the icon to display.
     */
    public function icon(): string
    {
        // TODO: use card type to provide different icons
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
