<?php

declare(strict_types=1);

namespace App\Contracts\Models;

use App\Enums\DocumentTypes;

interface DocumentDataContract
{
    /**
     * Define which document type this model is responsible for.
     */
    public static function documentType(): DocumentTypes;

    /**
     * Define the relation name on the User model.
     */
    public function relationName(): string;
}
