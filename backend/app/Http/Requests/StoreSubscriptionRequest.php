<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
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
            'name'              => ['required', 'string', 'max:255'],
            'price'             => ['required', 'numeric', 'min:0'],
            'billing_period'    => ['required', 'in:weekly,monthly,yearly'],
            'next_billing_date' => ['required', 'date'],
            'category_id'       => ['nullable', 'integer', 'exists:categories,id'],
            'note'              => ['nullable', 'string'],
        ];
    }
}
