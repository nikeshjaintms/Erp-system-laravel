<?php

namespace App\Http\Requests\Stock;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AdjustStockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-inventory') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'new_quantity' => ['required', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Custom attribute names for validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'new_quantity' => 'new stock quantity',
            'reason' => 'adjustment reason',
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'new_quantity.required' => 'Please enter the verified physical count quantity.',
            'new_quantity.numeric' => 'The physical count must be a valid number.',
            'new_quantity.min' => 'The physical count quantity cannot be less than 0.',
            'reason.required' => 'Please provide an adjustment reason or audit notes.',
            'reason.max' => 'The adjustment reason cannot exceed 500 characters.',
        ];
    }
}
