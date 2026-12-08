<?php

namespace App\Http\Requests\Items;

use App\Models\Item;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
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
        /** @var Item|string|null $item */
        $item = $this->route('item');
        $itemId = $item instanceof Item ? $item->id : $item;

        return [
            'item_code' => ['required', 'string', 'max:50', Rule::unique('items', 'item_code')->ignore($itemId)],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'unit' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:100'],
            'opening_stock' => ['nullable', 'numeric', 'min:0'],
            'opening_stock_date' => ['nullable', 'date'],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_code.required' => 'The Item Code / SKU field is required.',
            'item_code.unique' => 'This Item Code / SKU is already registered in Item Master.',
            'item_code.max' => 'The Item Code / SKU cannot exceed 50 characters.',
            'name.required' => 'The Item Name field is required.',
            'name.max' => 'The Item Name cannot exceed 255 characters.',
            'is_active.boolean' => 'The active status must be true or false.',
        ];
    }
}
