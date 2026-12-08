<?php

namespace App\Http\Requests\Billing;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBillingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('access-operations') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'tax_category' => ['nullable', 'string', 'max:100'],
            'billing_code' => ['nullable', 'string', 'max:100'],
            'sale_account' => ['nullable', 'string', 'max:100'],
            'work_order_no' => ['nullable', 'string', 'max:100'],
            'godown' => ['required', 'string', 'max:255'],
            'godown_id' => ['nullable', 'exists:godowns,id'],
            'site_address' => ['required', 'string'],
            'billing_address' => ['required', 'string'],

            'hire_charges_before_discount' => ['nullable', 'numeric', 'min:0'],
            'is_discount_enabled' => ['nullable', 'boolean'],
            'discount_amt' => ['nullable', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'total_hire_amt' => ['nullable', 'numeric', 'min:0'],

            'breakage_charges' => ['nullable', 'numeric', 'min:0'],
            'loss_charges' => ['nullable', 'numeric', 'min:0'],
            'repair_charges' => ['nullable', 'numeric', 'min:0'],
            'cartage' => ['nullable', 'numeric', 'min:0'],
            'loading' => ['nullable', 'numeric', 'min:0'],
            'unloading' => ['nullable', 'numeric', 'min:0'],
            'laffa' => ['nullable', 'numeric', 'min:0'],
            'miscellaneous' => ['nullable', 'numeric', 'min:0'],
            'green_tax' => ['nullable', 'numeric', 'min:0'],
            'dismantling_charges' => ['nullable', 'numeric', 'min:0'],
            'painting_charges' => ['nullable', 'numeric', 'min:0'],

            'taxable_amt' => ['nullable', 'numeric', 'min:0'],
            'tcs_category' => ['nullable', 'string', 'max:100'],
            'tcs_percent' => ['nullable', 'numeric', 'min:0'],
            'tcs_amt' => ['nullable', 'numeric', 'min:0'],
            'cgst_enabled' => ['nullable', 'boolean'],
            'cgst_percent' => ['nullable', 'numeric', 'min:0'],
            'cgst_amt' => ['nullable', 'numeric', 'min:0'],
            'sgst_enabled' => ['nullable', 'boolean'],
            'sgst_percent' => ['nullable', 'numeric', 'min:0'],
            'sgst_amt' => ['nullable', 'numeric', 'min:0'],
            'igst_enabled' => ['nullable', 'boolean'],
            'igst_percent' => ['nullable', 'numeric', 'min:0'],
            'igst_amt' => ['nullable', 'numeric', 'min:0'],
            'round_off_enabled' => ['nullable', 'boolean'],
            'round_off_amt' => ['nullable', 'numeric'],
            'net_amt' => ['nullable', 'numeric'],

            'narration' => ['nullable', 'string', 'max:1000'],
            'code_away_from_provision' => ['nullable', 'string', 'max:255'],
            'irn' => ['nullable', 'string', 'max:255'],
            'ack_no' => ['nullable', 'string', 'max:255'],
            'ack_date' => ['nullable', 'date'],
            'new_bill_against_old_cancelled' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.item_code' => ['required', 'string', 'max:100'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.item_group' => ['nullable', 'string', 'max:100'],
            'items.*.from_date' => ['required', 'date'],
            'items.*.to_date' => ['required', 'date'],
            'items.*.quantity' => ['required', 'numeric'],
            'items.*.days' => ['nullable', 'integer', 'min:0'],
            'items.*.days_qty' => ['nullable', 'numeric'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.amt' => ['nullable', 'numeric'],
            'items.*.dis_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.dis_amt' => ['nullable', 'numeric', 'min:0'],
            'items.*.amt_after_dis' => ['nullable', 'numeric'],
            'items.*.total_amt' => ['nullable', 'numeric'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date' => 'Bill Date',
            'client_id' => 'Client / Company Name',
            'from_date' => 'Rental From Date',
            'to_date' => 'Rental To Date',
            'tax_category' => 'Tax Category',
            'billing_code' => 'Billing Code',
            'sale_account' => 'Sale Account',
            'work_order_no' => 'Work Order No',
            'godown' => 'Dispatch Godown',
            'site_address' => 'Site Address',
            'billing_address' => 'Billing Address',
            'breakage_charges' => 'Breakage Charges',
            'loss_charges' => 'Loss Charges',
            'repair_charges' => 'Repair Charges',
            'cartage' => 'Cartage / Freight Charges',
            'loading' => 'Loading Charges',
            'unloading' => 'Unloading Charges',
            'laffa' => 'LAFFA Charges',
            'miscellaneous' => 'Miscellaneous',
            'dismantling_charges' => 'Dismantling',
            'painting_charges' => 'Painting',
            'green_tax' => 'Green Tax',
            'narration' => 'Narration / Bill Remarks',
            'irn' => 'IRN (Invoice Reference Number)',
            'code_away_from_provision' => 'Code away from Provision',
            'ack_no' => 'Acknowledgment No (Ack No)',
            'ack_date' => 'Acknowledgment Date',
            'new_bill_against_old_cancelled' => 'New Bill against old cancelled reference',
            'items' => 'Line Items',
            'items.*.item_code' => 'Item Code',
            'items.*.item_name' => 'Item Name',
            'items.*.from_date' => 'Rental From Date',
            'items.*.to_date' => 'Rental To Date',
            'items.*.quantity' => 'Quantity',
            'items.*.rate' => 'Rate',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.required' => 'The Bill Date field is required.',
            'date.date' => 'The Bill Date must be a valid calendar date.',
            'client_id.required' => 'The Client / Company Name field is required.',
            'client_id.exists' => 'The selected Client / Company Name does not exist in records.',
            'from_date.required' => 'The Rental From Date field is required.',
            'from_date.date' => 'The Rental From Date must be a valid calendar date.',
            'to_date.required' => 'The Rental To Date field is required.',
            'to_date.date' => 'The Rental To Date must be a valid calendar date.',
            'to_date.after_or_equal' => 'The Rental To Date must be on or after Rental From Date.',
            'godown.required' => 'The Dispatch Godown field is required.',
            'site_address.required' => 'The Site Address field is required.',
            'billing_address.required' => 'The Billing Address field is required.',
            'tax_category.required' => 'The Tax Category field is required.',
            'sale_account.required' => 'The Sale Account field is required.',
            'items.required' => 'The Line Items field is required. Please add at least one line item.',
            'items.min' => 'The Line Items field is required. Please add at least one line item.',
            'items.*.item_code.required' => 'The Item Code field is required.',
            'items.*.item_name.required' => 'The Item Name field is required.',
            'items.*.from_date.required' => 'The From Date field is required.',
            'items.*.to_date.required' => 'The To Date field is required.',
            'items.*.quantity.required' => 'The Quantity field is required.',
            'items.*.quantity.min' => 'The Quantity must be greater than zero.',
            'items.*.rate.required' => 'The Rate field is required.',
            'items.*.rate.min' => 'The Rate must be zero or a positive amount.',
        ];
    }
}
