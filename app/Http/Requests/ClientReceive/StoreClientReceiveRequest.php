<?php

namespace App\Http\Requests\ClientReceive;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
            'billing_code' => ['nullable', 'string', 'max:100'],
            'client_ref_no' => ['nullable', 'string', 'max:100'],
            'godown' => ['nullable', 'string', 'max:255'],
            'godown_id' => ['nullable', 'exists:godowns,id'],
            'site_address' => ['required', 'string'],
            'billing_address' => ['required', 'string'],
            'total_weight_manual' => ['nullable', 'numeric', 'min:0'],

            // Items table validation is disabled.
            'items' => ['nullable', 'array'],

            // Transport & Gate Entry (Validation removed — all optional)
            'transporter_id' => ['nullable', 'string', 'max:100'],
            'transporter_name' => ['nullable', 'string', 'max:255'],
            'transporter_gst_no' => ['nullable', 'string', 'max:20'],
            'eway_bill_no' => ['nullable', 'string', 'max:100'],
            'eway_billing_date' => ['nullable', 'date'],
            'sending_state' => ['nullable', 'string', 'max:100'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'root_permit_no' => ['nullable', 'string', 'max:100'],

            'vehicle_number' => ['nullable', 'string', 'max:50'],
            'gate_entry_no' => ['nullable', 'string', 'max:100'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'truck_in_time' => ['nullable', 'string', 'max:50'],
            'truck_out_time' => ['nullable', 'string', 'max:50'],
            'time_out_dispatch' => ['nullable', 'string', 'max:50'],
            'toll_kanta_name' => ['nullable', 'string', 'max:150'],
            'toll_receipt_no' => ['nullable', 'string', 'max:100'],

            'driver_name' => ['nullable', 'string', 'max:150'],
            'driver_mobile_no' => ['nullable', 'string', 'max:20'],
            'driver_aadhaar_no' => ['nullable', 'string', 'max:20'],
            'driver_license' => ['nullable', 'string', 'max:100'],
            'driver_address' => ['nullable', 'string', 'max:255'],

            'gr_no' => ['nullable', 'string', 'max:100'],
            'gr_date' => ['nullable', 'date'],
            'gr_to' => ['nullable', 'string', 'max:100'],
            'mt' => ['nullable', 'string', 'max:50'],
            'mode_of_transport' => ['nullable', 'string', 'max:50'],
            'work_order_no' => ['nullable', 'string', 'max:100'],
            'against_challan_no' => ['nullable', 'string', 'max:100'],
            'tax_category' => ['nullable', 'string', 'max:100'],
            'use_print_setting' => ['nullable', 'string', 'max:50'],

            'cartage' => ['nullable', 'numeric', 'min:0'],
            'cartage_rate_per_ton' => ['nullable', 'numeric', 'min:0'],
            'loading' => ['nullable', 'numeric', 'min:0'],
            'unloading' => ['nullable', 'numeric', 'min:0'],
            'laffa_charges' => ['nullable', 'numeric', 'min:0'],
            'misc_charges' => ['nullable', 'numeric', 'min:0'],
            'green_tax' => ['nullable', 'numeric', 'min:0'],
            'loss_charges' => ['nullable', 'numeric', 'min:0'],
            'dismantling_charges' => ['nullable', 'numeric', 'min:0'],
            'painting_charges' => ['nullable', 'numeric', 'min:0'],
            'repair_charges' => ['nullable', 'numeric', 'min:0'],
            'breakage_charges' => ['nullable', 'numeric', 'min:0'],
            'approx_value_of_goods' => ['nullable', 'numeric', 'min:0'],
            'approx_tax_value' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],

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
            'distance_km.min' => 'The Distance (km) cannot be negative.',
            'cartage.min' => 'The Cartage cannot be negative.',
            'loading.min' => 'The Loading Charges cannot be negative.',
            'unloading.min' => 'The Unloading Charges cannot be negative.',
            'misc_charges.min' => 'The Misc Charges cannot be negative.',
            'total_weight_manual.min' => 'The Manual Total Weight cannot be negative.',
        ];
    }
}
