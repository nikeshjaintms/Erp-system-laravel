<?php

namespace App\Http\Requests\ClientIssue;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientIssueRequest extends FormRequest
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
     * Strips empty or unselected line item rows so they do not trigger validation failures.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('items') && is_array($this->items)) {
            $filtered = array_filter($this->items, function ($row) {
                return ! empty($row['item_id']) || (! empty($row['quantity']) && (float) $row['quantity'] > 0);
            });
            $this->merge([
                'items' => array_values($filtered),
            ]);
        }

        $igstRate = $this->filled('igst_rate') ? (float) $this->igst_rate : 0.0;
        $cgstRate = $this->filled('cgst_rate') ? (float) $this->cgst_rate : 0.0;
        $sgstRate = $this->filled('sgst_rate') ? (float) $this->sgst_rate : 0.0;

        $taxCategory = $this->tax_category;
        if (! $taxCategory || ($igstRate > 0 && $cgstRate <= 0)) {
            $taxCategory = ($igstRate > 0) ? 'IGST 18%' : 'GST 18% (Standard)';
        }

        $this->merge([
            'cgst_rate' => $cgstRate,
            'cgst_amount' => $this->filled('cgst_amount') ? (float) $this->cgst_amount : 0.0,
            'sgst_rate' => $sgstRate,
            'sgst_amount' => $this->filled('sgst_amount') ? (float) $this->sgst_amount : 0.0,
            'igst_rate' => $igstRate,
            'igst_amount' => $this->filled('igst_amount') ? (float) $this->igst_amount : 0.0,
            'tax_category' => $taxCategory,
            'transporter_gst_no' => $this->filled('transporter_gst_no') ? strtoupper(trim((string) $this->transporter_gst_no)) : $this->transporter_gst_no,
            'vehicle_number' => $this->filled('vehicle_number') ? strtoupper(trim((string) $this->vehicle_number)) : $this->vehicle_number,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'issue_no' => ['required', 'string', 'max:50', 'unique:client_issues,issue_no'],
            'date' => ['required', 'date'],
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'godown' => ['required', 'string', 'max:150'],
            'godown_id' => ['nullable', 'integer', 'exists:godowns,id'],
            'billing_code' => ['required', 'string', 'max:100'],
            'client_ref_no' => ['required', 'string', 'max:100'],
            'site_address' => ['required', 'string', 'max:1000'],
            'billing_address' => ['required', 'string', 'max:1000'],

            // Items array validation
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.item_weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.total_weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.work_order_no' => ['nullable', 'string', 'max:100'],

            // Details tab fields (ALL MANDATORY as requested by user)
            'transporter_id' => ['required', 'string', 'max:100'],
            'transporter_name' => ['required', 'string', 'max:150'],
            'transporter_gst_no' => ['required', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'eway_bill_no' => ['required', 'string', 'max:100'],
            'eway_billing_date' => ['required', 'date'],
            'sending_state' => ['required', 'string', 'max:100'],
            'distance_km' => ['required', 'numeric', 'min:0'],
            'root_permit_no' => ['required', 'string', 'max:100'],

            'vehicle_number' => ['required', 'string', 'max:50'],
            'gate_entry_no' => ['required', 'string', 'max:100'],
            'truck_in_time' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'truck_out_time' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'time_out_dispatch' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'toll_kanta_name' => ['required', 'string', 'max:100'],
            'toll_receipt_no' => ['required', 'string', 'max:100'],
            'total_weight_kg' => ['required', 'numeric', 'min:0'],

            'driver_name' => ['required', 'string', 'max:100'],
            'driver_mobile_no' => ['required', 'digits:10'],
            'driver_aadhaar_no' => ['required', 'digits:12'],
            'driver_license' => ['required', 'string', 'max:100'],
            'driver_address' => ['required', 'string', 'max:1000'],

            'gr_no' => ['required', 'string', 'max:100'],
            'gr_date' => ['required', 'date'],
            'gr_to' => ['required', 'string', 'max:100'],
            'mt' => ['required', 'string', 'max:50'],
            'valid_upto' => ['required', 'date'],
            'mode_of_transport' => ['required', 'string', 'max:100'],
            'work_order_no' => ['required', 'string', 'max:100'],
            'use_print_setting' => ['required', 'string', 'max:50'],

            'cartage' => ['required', 'numeric', 'min:0'],
            'cartage_rate_per_ton' => ['required', 'numeric', 'min:0'],
            'loading' => ['required', 'numeric', 'min:0'],
            'unloading' => ['required', 'numeric', 'min:0'],
            'laffa_charges' => ['required', 'numeric', 'min:0'],
            'misc_charges' => ['required', 'numeric', 'min:0'],
            'green_tax' => ['required', 'numeric', 'min:0'],
            'painting_charges' => ['required', 'numeric', 'min:0'],
            'dismantling_charges' => ['required', 'numeric', 'min:0'],
            'approx_value_of_goods' => ['required', 'numeric', 'min:0'],
            'approx_tax_value' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:1000'],

            // Approx Tax Calculation tab fields
            'approx_taxable_amt' => ['required', 'numeric', 'min:0'],
            'cgst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cgst_amount' => ['nullable', 'numeric', 'min:0'],
            'sgst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sgst_amount' => ['nullable', 'numeric', 'min:0'],
            'igst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'igst_amount' => ['nullable', 'numeric', 'min:0'],
            'net_amount' => ['required', 'numeric', 'min:0'],
            'dispatch_from_diff_bill_from' => ['nullable', 'boolean'],
            'tax_category' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'issue_no' => 'Issue Number',
            'date' => 'Dispatch Date',
            'client_id' => 'Client',
            'godown' => 'Dispatch Godown',
            'items' => 'Line Items',
            'items.*.item_id' => 'Item Code',
            'items.*.quantity' => 'Quantity',
            'vehicle_number' => 'Vehicle Number',
            'gate_entry_no' => 'Gate Entry No',
            'transporter_name' => 'Transporter Name',
            'transporter_gst_no' => 'Transporter GST No',
            'eway_bill_no' => 'E-Way Bill No',
            'eway_billing_date' => 'E-Way Billing Date',
            'sending_state' => 'Sending State',
            'distance_km' => 'Distance (km)',
            'root_permit_no' => 'Root Permit No',
            'truck_in_time' => 'Truck IN Time',
            'truck_out_time' => 'Truck OUT Time',
            'time_out_dispatch' => 'Time Out Dispatch',
            'toll_kanta_name' => 'Toll Kanta Name',
            'toll_receipt_no' => 'Toll Receipt No',
            'total_weight_kg' => 'Total Weight (kg)',
            'driver_name' => 'Driver Name',
            'driver_mobile_no' => 'Driver Mobile No',
            'driver_aadhaar_no' => 'Driver Aadhaar No',
            'driver_license' => 'Driver License No',
            'driver_address' => 'Driver Address',
            'gr_no' => 'GR No',
            'gr_date' => 'GR Date',
            'gr_to' => 'GR To Destination',
            'mt' => 'MT Specification',
            'valid_upto' => 'Validity Date',
            'mode_of_transport' => 'Mode of Transport',
            'work_order_no' => 'Work Order No',
            'use_print_setting' => 'Print Setting',
            'cartage' => 'Cartage',
            'cartage_rate_per_ton' => 'Cartage Rate / Ton',
            'loading' => 'Loading Charges',
            'unloading' => 'Unloading Charges',
            'laffa_charges' => 'LAFFA Charges',
            'misc_charges' => 'Misc Charges',
            'green_tax' => 'Green Tax',
            'painting_charges' => 'Painting Charges',
            'dismantling_charges' => 'Dismantling Charges',
            'approx_value_of_goods' => 'Approx Value of Goods',
            'approx_tax_value' => 'Approx Tax Value',
            'description' => 'Remarks / Instructions',
            'approx_taxable_amt' => 'Approx Taxable Amount',
            'cgst_rate' => 'CGST Rate',
            'sgst_rate' => 'SGST Rate',
            'net_amount' => 'Net Amount',
            'tax_category' => 'Tax Category',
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
            'issue_no.unique' => 'This Issue Number has already been used.',
            'client_id.exists' => 'The selected Client was not found in records.',
            'transporter_gst_no.size' => 'The Transporter GST No must be 15 characters (e.g. 24AABCN1234F1Z5).',
            'transporter_gst_no.regex' => 'The Transporter GST No format is invalid (e.g. 24AABCN1234F1Z5).',
            'driver_mobile_no.digits' => 'The Driver Mobile No must be exactly 10 digits.',
            'driver_aadhaar_no.digits' => 'The Driver Aadhaar No must be exactly 12 digits.',
            'truck_in_time.regex' => 'Please select a valid Truck IN Time.',
            'truck_out_time.regex' => 'Please select a valid Truck OUT Time.',
            'time_out_dispatch.regex' => 'Please select a valid Time Out Dispatch.',
            'items.required' => 'The Line Items field is required.',
            'items.min' => 'The Line Items field is required.',
            'items.*.item_id.required' => 'The Item Code field is required.',
            'items.*.quantity.required' => 'The Quantity field is required.',
            'items.*.quantity.gt' => 'The Quantity must be greater than zero.',
        ];
    }
}
