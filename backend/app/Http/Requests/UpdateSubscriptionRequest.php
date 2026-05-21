<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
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
            'name'              => ['sometimes', 'string', 'max:255'],
            'price'             => ['sometimes', 'numeric', 'min:0'],
            'billing_period'    => ['sometimes', 'in:weekly,monthly,yearly'],
            'next_billing_date' => ['sometimes', 'date'],
            'category_id'       => ['nullable', 'integer', 'exists:categories,id'],
            'note'              => ['nullable', 'string'],
        ];
    }
}
