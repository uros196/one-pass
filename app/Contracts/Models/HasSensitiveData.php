<?php

declare(strict_types=1);

namespace App\Contracts\Models;

interface HasSensitiveData
{
    /**
     * Define the resource class or a class for each operation.
     *
     * Available array keys: index, show, edit.
     * If using an array, include every key.
     */
    public function dataResource(): string|array;

    /**
     * Define the form request class or a class for each operation.
     *
     * Available array keys: store and update.
     * If using an array, include every key.
     */
    public function dataFormRequest(): string|array;

    /**
     * Define the data registrar.
     */
    public function dataRegistrar(): string;
}
