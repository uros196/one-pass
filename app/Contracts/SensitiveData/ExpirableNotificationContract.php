<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData;

interface ExpirableNotificationContract
{
    /**
     * Define the icon to display.
     */
    public function icon(): string;

    /**
     * Define the name to display.
     */
    public function name(): string;

    /**
     * Get the link to edit or view the data.
     */
    public function link(): string;
}
