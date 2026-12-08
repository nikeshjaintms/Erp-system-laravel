<?php

namespace App\Http\Requests\WorkOrder;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-operations') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'work_order_no' => ['required', 'string', 'max:100', 'unique:work_orders,work_order_no'],
            'date' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'godown' => ['required', 'string', 'max:255'],
            'godown_id' => ['nullable', 'exists:godowns,id'],
            'client_so_no' => ['nullable', 'string', 'max:100'],

            'is_tonnage_rate_used' => ['nullable', 'boolean'],
            'tonnage_rate' => ['nullable', 'numeric', 'min:0'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'gst_amount' => ['nullable', 'numeric', 'min:0'],
            'final_total' => ['nullable', 'numeric', 'min:0'],

            'has_validity' => ['nullable', 'boolean'],
            'validity_from_date' => ['nullable', 'date'],
            'validity_to_date' => ['nullable', 'date', 'after_or_equal:validity_from_date'],

            'site_address' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'string'],
            'is_manual_address' => ['nullable', 'boolean'],
            'manual_address' => ['nullable', 'string'],

            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:Active,Completed,Cancelled'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.item_code' => ['required', 'string', 'max:100'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.days' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.hire_rate' => ['required', 'numeric', 'min:0'],
            'items.*.amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'work_order_no' => 'Work Order No',
            'date' => 'Work Order Date',
            'client_id' => 'Client / Company Name',
            'godown' => 'Godown',
            'client_so_no' => 'Client So.No',
            'tonnage_rate' => 'Used Tonnage Rate',
            'gst_rate' => 'GST Rate (%)',
            'validity_from_date' => 'Validity From Date',
            'validity_to_date' => 'Validity To Date',
            'site_address' => 'Site Address',
            'billing_address' => 'Billing Address',
            'manual_address' => 'Manual Address',
            'description' => 'Terms & Description',
            'items' => 'Line Items',
            'items.*.item_code' => 'Item Code',
            'items.*.item_name' => 'Item Name',
            'items.*.days' => 'Days',
            'items.*.quantity' => 'Quantity',
            'items.*.hire_rate' => 'Hire Rate',
            'items.*.amount' => 'Amount',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'work_order_no.required' => 'The Work Order No field is required.',
            'work_order_no.unique' => 'The Work Order No has already been taken.',
            'date.required' => 'The Work Order Date field is required.',
            'date.date' => 'The Work Order Date must be a valid calendar date.',
            'client_id.required' => 'The Client / Company Name field is required.',
            'client_id.exists' => 'The selected Client does not exist in records.',
            'godown.required' => 'The Godown field is required.',
            'validity_to_date.after_or_equal' => 'The Validity To Date must be on or after From Date.',
            'site_address.required' => 'The Site Address field is required.',
            'billing_address.required' => 'The Billing Address field is required.',
            'items.required' => 'The Line Items field is required. Please add at least one line item.',
            'items.min' => 'The Line Items field is required. Please add at least one line item.',
            'items.*.item_code.required' => 'The Item Code field is required.',
            'items.*.item_name.required' => 'The Item Name field is required.',
            'items.*.quantity.required' => 'The Quantity field is required.',
            'items.*.quantity.min' => 'The Quantity must be greater than zero.',
            'items.*.hire_rate.required' => 'The Hire Rate field is required.',
            'items.*.hire_rate.min' => 'The Hire Rate must be zero or a positive amount.',
        ];
    }
}
