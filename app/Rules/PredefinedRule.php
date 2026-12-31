<?php

declare(strict_types=1);

namespace App\Rules;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PredefinedRule
{
    /**
     * Return the predefined validation rules for passwords.
     */
    public static function password(): array
    {
        return [
            'required',
            'confirmed',
            Password::defaults()
        ];
    }

    /**
     * Return the predefined validation rules for email addresses.
     * The column is used for the uniqueness check.
     */
    public static function email(string $model, string $column = 'NULL'): array
    {
        return [
            'required', 'string', 'lowercase', 'email', 'max:255',
            Rule::unique($model, $column)
        ];
    }
}
