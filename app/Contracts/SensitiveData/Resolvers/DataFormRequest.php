<?php

declare(strict_types=1);

namespace App\Contracts\SensitiveData\Resolvers;

use Illuminate\Foundation\Http\FormRequest;

interface DataFormRequest
{
    /**
     * Get the bound form request.
     */
    public function get(): FormRequest;
}
