<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientIssue extends Model
{
    use HasFactory;

    protected $table = 'client_issues';

    protected $fillable = [
        'issue_no',
        'date',
        'client_id',
        'billing_code',
        'client_ref_no',
        'godown',
        'godown_id',
        'site_address',
        'billing_address',
        'total_weight_manual',
        'total_weight_actual',
        'total_quantity',
        'status',
        'cartage',
        'loading',
        'laffa_charges',
        'misc_charges',
        'vehicle_number',
        'transporter_name',
        'transporter_gst_no',
        'total_weight_kg',
        'driver_name',
        'toll_receipt_no',
        'driver_mobile_no',
        'work_order_no',
        'cartage_rate_per_ton',
        'dismantling_charges',
        'time_out_dispatch',
        'green_tax',
        'root_permit_no',
        'approx_value_of_goods',
        'sending_state',
        'gr_date',
        'gr_no',
        'gr_to',
        'mt',
        'driver_license',
        'mode_of_transport',
        'valid_upto',
        'painting_charges',
        'transporter_id',
        'eway_bill_no',
        'eway_billing_date',
        'approx_tax_value',
        'use_print_setting',
        'unloading',
        'truck_in_time',
        'truck_out_time',
        'toll_kanta_name',
        'driver_aadhaar_no',
        'distance_km',
        'gate_entry_no',
        'driver_address',
        'description',
        'approx_taxable_amt',
        'cgst_rate',
        'cgst_amount',
        'sgst_rate',
        'sgst_amount',
        'igst_rate',
        'igst_amount',
        'net_amount',
        'dispatch_from_diff_bill_from',
        'tax_category',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'gr_date' => 'date',
            'valid_upto' => 'date',
            'eway_billing_date' => 'date',
            'total_weight_manual' => 'decimal:4',
            'total_weight_actual' => 'decimal:4',
            'total_quantity' => 'decimal:4',
            'total_weight_kg' => 'decimal:4',
            'approx_value_of_goods' => 'decimal:2',
            'approx_tax_value' => 'decimal:2',
            'approx_taxable_amt' => 'decimal:2',
            'cgst_rate' => 'decimal:2',
            'cgst_amount' => 'decimal:2',
            'sgst_rate' => 'decimal:2',
            'sgst_amount' => 'decimal:2',
            'igst_rate' => 'decimal:2',
            'igst_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'dispatch_from_diff_bill_from' => 'boolean',
        ];
    }

    /**
     * Client to whom materials are issued.
     *
     * @return BelongsTo<clients, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    /**
     * Line items in this issue transaction.
     *
     * @return HasMany<ClientIssueItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ClientIssueItem::class, 'client_issue_id');
    }

    /**
     * Godown facility reference.
     *
     * @return BelongsTo<Godown, $this>
     */
    public function godownFacility(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    /**
     * User who created this record.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
