<?php

namespace App\Http\Requests\ClientReceive;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreClientReceiveRequest extends FormRequest
{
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

        if ($this->has('partial_assembly') && is_array($this->partial_assembly)) {
            $filteredAssembly = array_filter($this->partial_assembly, function ($row) {
                return ! empty($row['assembly_name']) || ! empty($row['item_name']) || ! empty($row['assembly_received']) || ! empty($row['item_received']);
            });
            $this->merge([
                'partial_assembly' => array_values($filteredAssembly),
            ]);
        }

        $this->merge([
            'transporter_gst_no' => $this->filled('transporter_gst_no') ? strtoupper(trim((string) $this->transporter_gst_no)) : $this->transporter_gst_no,
            'vehicle_number' => $this->filled('vehicle_number') ? strtoupper(trim((string) $this->vehicle_number)) : $this->vehicle_number,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'receive_no' => ['required', 'string', 'max:50', 'unique:client_receives,receive_no'],
            'date' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'billing_code' => ['required', 'string', 'max:100'],
            'client_ref_no' => ['required', 'string', 'max:100'],
            'godown' => ['required', 'string', 'max:255'],
            'godown_id' => ['nullable', 'exists:godowns,id'],
            'site_address' => ['required', 'string'],
            'billing_address' => ['required', 'string'],
            'total_weight_manual' => ['nullable', 'numeric', 'min:0'],

            // Items table
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.against_assembly' => ['nullable', 'string', 'max:100'],
            'items.*.balance' => ['nullable', 'numeric'],
            'items.*.rejected_qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.breakage_qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.breakage_rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.breakage_desc' => ['nullable', 'string', 'max:255'],
            'items.*.repair_qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.repair_rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.repair_desc' => ['nullable', 'string', 'max:255'],

            // Transport & Gate Entry (All fields required)
            'transporter_id' => ['required', 'string', 'max:100'],
            'transporter_name' => ['required', 'string', 'max:255'],
            'transporter_gst_no' => ['required', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'eway_bill_no' => ['required', 'string', 'max:100'],
            'eway_billing_date' => ['required', 'date'],
            'sending_state' => ['required', 'string', 'max:100'],
            'distance_km' => ['required', 'numeric', 'min:0'],
            'root_permit_no' => ['required', 'string', 'max:100'],

            'vehicle_number' => ['required', 'string', 'max:50'],
            'gate_entry_no' => ['required', 'string', 'max:100'],
            'total_weight_kg' => ['required', 'numeric', 'min:0'],
            'truck_in_time' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'truck_out_time' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'time_out_dispatch' => ['required', 'string', 'max:50', 'regex:/^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i'],
            'toll_kanta_name' => ['required', 'string', 'max:150'],
            'toll_receipt_no' => ['required', 'string', 'max:100'],

            'driver_name' => ['required', 'string', 'max:150'],
            'driver_mobile_no' => ['required', 'digits:10'],
            'driver_aadhaar_no' => ['required', 'digits:12'],
            'driver_license' => ['required', 'string', 'max:100'],
            'driver_address' => ['required', 'string', 'max:255'],

            'gr_no' => ['required', 'string', 'max:100'],
            'gr_date' => ['required', 'date'],
            'gr_to' => ['required', 'string', 'max:100'],
            'mt' => ['required', 'string', 'max:50'],
            'mode_of_transport' => ['required', 'string', 'max:50'],
            'work_order_no' => ['required', 'string', 'max:100'],
            'against_challan_no' => ['required', 'string', 'max:100'],
            'tax_category' => ['required', 'string', 'max:100'],
            'use_print_setting' => ['required', 'string', 'max:50'],

            'cartage' => ['required', 'numeric', 'min:0'],
            'cartage_rate_per_ton' => ['required', 'numeric', 'min:0'],
            'loading' => ['required', 'numeric', 'min:0'],
            'unloading' => ['required', 'numeric', 'min:0'],
            'laffa_charges' => ['required', 'numeric', 'min:0'],
            'misc_charges' => ['required', 'numeric', 'min:0'],
            'green_tax' => ['required', 'numeric', 'min:0'],
            'loss_charges' => ['required', 'numeric', 'min:0'],
            'dismantling_charges' => ['required', 'numeric', 'min:0'],
            'painting_charges' => ['required', 'numeric', 'min:0'],
            'repair_charges' => ['required', 'numeric', 'min:0'],
            'breakage_charges' => ['required', 'numeric', 'min:0'],
            'approx_value_of_goods' => ['required', 'numeric', 'min:0'],
            'approx_tax_value' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],

            'partial_assembly' => ['nullable', 'array'],
            'partial_assembly.*.assembly_name' => ['nullable', 'string', 'max:255'],
            'partial_assembly.*.item_name' => ['nullable', 'string', 'max:255'],
            'partial_assembly.*.assembly_received' => ['nullable', 'numeric'],
            'partial_assembly.*.item_issue' => ['nullable', 'numeric'],
            'partial_assembly.*.item_received' => ['nullable', 'numeric'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'receive_no' => 'Receive Voucher Number',
            'date' => 'Return Date',
            'client_id' => 'Client',
            'godown' => 'Receiving Godown',
            'items' => 'Line Items',
            'items.*.item_id' => 'Item Code',
            'items.*.quantity' => 'Quantity',
            'vehicle_number' => 'Vehicle Number',
            'gate_entry_no' => 'Gate Entry No',
            'transporter_name' => 'Transporter Name',
            'transporter_gst_no' => 'Transporter GSTIN',
            'mode_of_transport' => 'Mode of Transport',
            'total_weight_manual' => 'Manual Total Weight',
            'driver_name' => 'Driver Name',
            'driver_mobile_no' => 'Driver Mobile No',
            'driver_license' => 'Driver License No',
            'driver_aadhaar_no' => 'Driver Aadhaar No',
            'driver_address' => 'Driver Address',
            'truck_in_time' => 'Truck IN Time',
            'truck_out_time' => 'Truck OUT Time',
            'toll_kanta_name' => 'Toll Kanta Name',
            'distance_km' => 'Distance (km)',
            'cartage' => 'Cartage',
            'loading' => 'Loading Charges',
            'unloading' => 'Unloading Charges',
            'laffa_charges' => 'LAFFA Charges',
            'misc_charges' => 'Misc Charges',
            'green_tax' => 'Green Tax',
            'root_permit_no' => 'Root Permit No',
            'approx_value_of_goods' => 'Approx Value of Goods',
            'sending_state' => 'Sending State',
            'gr_to' => 'GR To',
            'mt' => 'MT',
            'tax_category' => 'Tax Category',
            'approx_tax_value' => 'Approx Tax Value',
            'use_print_setting' => 'Use Print Setting',
            'repair_charges' => 'Repair Charges',
            'breakage_charges' => 'Breakage Charges',
            'work_order_no' => 'Work Order No',
            'cartage_rate_per_ton' => 'Cartage Rate Per Ton',
            'against_challan_no' => 'Against Challan No',
            'loss_charges' => 'Loss Charges',
            'dismantling_charges' => 'Dismantling Charges',
            'painting_charges' => 'Painting Charges',
            'transporter_id' => 'Transporter ID',
            'total_weight_kg' => 'Total Weight (KG)',
            'time_out_dispatch' => 'Time Out Dispatch',
            'description' => 'Remarks / Inspection Notes',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'receive_no.unique' => 'This Receive Voucher number has already been taken.',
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
            'items.*.quantity.min' => 'The Quantity must be greater than zero.',
            'items.*.rejected_qty.min' => 'The Rejected Quantity cannot be negative.',
            'distance_km.min' => 'The Distance (km) cannot be negative.',
            'cartage.min' => 'The Cartage cannot be negative.',
            'loading.min' => 'The Loading Charges cannot be negative.',
            'unloading.min' => 'The Unloading Charges cannot be negative.',
            'misc_charges.min' => 'The Misc Charges cannot be negative.',
            'total_weight_manual.min' => 'The Manual Total Weight cannot be negative.',
        ];
    }

    /**
     * Validate cross-field line-item invariants (e.g., rejected_qty <= quantity).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ((array) $this->input('items', []) as $index => $row) {
                $qty = (float) ($row['quantity'] ?? 0);
                $rej = (float) ($row['rejected_qty'] ?? 0);
                if ($rej > ($qty + 0.0001)) {
                    $validator->errors()->add("items.{$index}.rejected_qty", 'Rejected quantity cannot exceed returned quantity.');
                }
            }
        });
    }
}
