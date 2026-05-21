<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'currency'      => ['sometimes', 'string', 'size:3'],
            'timezone'      => ['sometimes', 'string', 'timezone:all'],
            'reminder_days' => ['sometimes', 'integer', 'min:0', 'max:30'],
        ];
    }
}
