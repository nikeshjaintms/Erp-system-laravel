<?php

namespace App\Http\Requests\Quotation;

use App\Models\clients;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-operations') ?? false;
    }

    /**
     * Prepare request data before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('items') && is_array($this->items)) {
            $filtered = array_filter($this->items, function ($row) {
                $hasName = ! empty(trim((string) ($row['item_name'] ?? '')));
                $hasId = ! empty($row['item_id']);
                $hasRate = isset($row['rate_rpd']) && (float) $row['rate_rpd'] > 0;
                $hasSec = isset($row['security_amt']) && (float) $row['security_amt'] > 0;
                $hasWt = isset($row['weight']) && (float) $row['weight'] > 0;

                return $hasName || $hasId || $hasRate || $hasSec || $hasWt;
            });
            $this->merge([
                'items' => array_values($filtered),
            ]);
        }

        if (empty(trim((string) $this->contractor_name)) && $this->filled('client_id')) {
            $client = clients::find($this->client_id);
            if ($client) {
                $this->merge([
                    'contractor_name' => $client->name,
                ]);
            }
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'quotation_no' => ['required', 'string', 'max:100', 'unique:quotations,quotation_no'],
            'date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:date'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'contractor_name' => ['required', 'string', 'max:255'],
            'godown' => ['nullable', 'string', 'max:255'],
            'godown_id' => ['nullable', 'exists:godowns,id'],
            'site_address' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'string'],
            'gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'terms_conditions' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:Pending,Approved,Rejected,Cancelled'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.item_code' => ['nullable', 'string', 'max:100'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.rate_rpd' => ['required', 'numeric', 'min:0'],
            'items.*.loss_charge' => ['nullable', 'numeric', 'min:0'],
            'items.*.days' => ['required', 'integer', 'min:1'],
            'items.*.security_amt' => ['nullable', 'numeric', 'min:0'],
            'items.*.weight' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'quotation_no' => 'Quotation No.',
            'date' => 'Quotation Date',
            'valid_until' => 'Valid Until',
            'client_id' => 'Client',
            'contractor_name' => 'Name of Contractor / Party',
            'godown' => 'Godown',
            'gst_rate' => 'GST Rate',
            'items' => 'Quotation Line Items',
            'items.*.item_name' => 'Item Name',
            'items.*.quantity' => 'Quantity',
            'items.*.rate_rpd' => 'Rate (RPD)',
            'items.*.loss_charge' => 'Loss Charge',
            'items.*.days' => 'Days',
            'items.*.security_amt' => 'Security Amt',
            'items.*.weight' => 'Weight',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'quotation_no.required' => 'The Quotation No. field is required.',
            'quotation_no.unique' => 'This Quotation No. has already been used.',
            'date.required' => 'The Quotation Date field is required.',
            'date.date' => 'The Quotation Date must be a valid date.',
            'valid_until.date' => 'The Valid Until date must be a valid date.',
            'valid_until.after_or_equal' => 'The Valid Until date must be on or after Quotation Date.',
            'contractor_name.required' => 'The Name of Contractor / Party field is required.',
            'gst_rate.numeric' => 'GST Rate must be a valid percentage.',
            'gst_rate.min' => 'GST Rate cannot be negative.',
            'gst_rate.max' => 'GST Rate cannot exceed 100%.',
            'items.required' => 'Please add at least one line item to the quotation.',
            'items.min' => 'Please add at least one line item to the quotation.',
            'items.*.item_name.required' => 'Item Name is required for each row.',
            'items.*.quantity.required' => 'Quantity is required.',
            'items.*.quantity.min' => 'Quantity must be greater than zero.',
            'items.*.rate_rpd.required' => 'Rate (RPD) is required.',
            'items.*.rate_rpd.min' => 'Rate (RPD) cannot be negative.',
            'items.*.days.required' => 'Days is required.',
            'items.*.days.min' => 'Days must be at least 1.',
        ];
    }
}
