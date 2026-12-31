<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth\Password;

use App\Rules\PredefinedRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => PredefinedRule::password(),
        ];
    }
}
