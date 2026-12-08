<?php

namespace App\Http\Requests\Billing;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBillingNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('access-operations') ?? false;
    }

    /**
     * Prepare the data for validation.
     * Filters out completely empty line item rows.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('items') && is_array($this->items)) {
            $filtered = array_filter($this->items, function ($row): bool {
                return ! empty($row['item_id'])
                    || ! empty($row['item_code'])
                    || ! empty($row['item_name'])
                    || (! empty($row['quantity']) && (float) $row['quantity'] > 0);
            });
            $this->merge([
                'items' => array_values($filtered),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'note_no' => ['nullable', 'string', 'max:50'],
            'note_type' => ['required', 'in:Credit Note,Debit Note'],
            'date' => ['required', 'date'],
            'billing_invoice_id' => ['required', 'integer', 'exists:billing_invoices,id'],
            'reason' => ['required', 'string', 'max:255'],
            'tax_category' => ['nullable', 'string', 'max:100'],

            'cgst_enabled' => ['nullable', 'boolean'],
            'cgst_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cgst_amt' => ['nullable', 'numeric', 'min:0'],
            'sgst_enabled' => ['nullable', 'boolean'],
            'sgst_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sgst_amt' => ['nullable', 'numeric', 'min:0'],
            'igst_enabled' => ['nullable', 'boolean'],
            'igst_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'igst_amt' => ['nullable', 'numeric', 'min:0'],
            'round_off_enabled' => ['nullable', 'boolean'],
            'round_off_amt' => ['nullable', 'numeric'],
            'subtotal_amt' => ['nullable', 'numeric', 'min:0'],
            'net_amt' => ['nullable', 'numeric', 'min:0'],

            'narration' => ['nullable', 'string', 'max:1000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'integer', 'exists:items,id'],
            'items.*.item_code' => ['required', 'string', 'max:100'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.sac_no' => ['nullable', 'string', 'max:30'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.days' => ['required', 'integer', 'min:1'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'note_type' => 'Note Type',
            'date' => 'Note Date',
            'billing_invoice_id' => 'Reference Invoice',
            'reason' => 'Adjustment Reason',
            'items' => 'Line Items',
            'items.*.item_code' => 'Item Code',
            'items.*.item_name' => 'Item Name',
            'items.*.quantity' => 'Quantity',
            'items.*.days' => 'Days',
            'items.*.rate' => 'Rate',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'billing_invoice_id.required' => 'Please select a reference Invoice.',
            'billing_invoice_id.exists' => 'The selected reference Invoice does not exist.',
            'note_type.required' => 'Please choose Credit Note or Debit Note.',
            'reason.required' => 'Please select or enter an Adjustment Reason.',
            'items.required' => 'Please add at least one adjustment line item.',
            'items.min' => 'Please add at least one adjustment line item.',
        ];
    }
}
