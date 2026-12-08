<?php

namespace App\Http\Requests\Stock;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddStockRequest extends FormRequest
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
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'godown_id' => ['nullable', 'integer', 'exists:godowns,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'type' => ['nullable', 'string', 'in:received,returned,adjustment'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:500'],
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
            'item_id' => 'item',
            'quantity' => 'quantity to add',
            'type' => 'entry type',
            'reference_no' => 'reference / invoice number',
            'remarks' => 'remarks or notes',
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
            'item_id.required' => 'Please select an item to add stock to.',
            'item_id.exists' => 'The selected item was not found.',
            'quantity.required' => 'Please enter the stock quantity to add.',
            'quantity.numeric' => 'Stock quantity must be a valid number.',
            'quantity.gt' => 'Stock quantity must be greater than 0.',
            'type.in' => 'Please select a valid stock entry type.',
            'reference_no.max' => 'The reference number cannot exceed 100 characters.',
            'remarks.max' => 'Remarks cannot exceed 500 characters.',
        ];
    }
}
