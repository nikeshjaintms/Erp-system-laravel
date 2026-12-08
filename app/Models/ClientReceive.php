<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientReceive extends Model
{
    use HasFactory;

    protected $table = 'client_receives';

    protected $fillable = [
        'receive_no',
        'date',
        'client_id',
        'billing_code',
        'client_ref_no',
        'godown',
        'godown_id',
        'site_address',
        'billing_address',
        'total_quantity',
        'total_weight_actual',
        'total_weight_manual',
        'total_rejected_qty',
        'total_breakage_amt',
        'total_repair_amt',
        'status',
        'transporter_name',
        'transporter_gst_no',
        'transporter_id',
        'vehicle_number',
        'total_weight_kg',
        'driver_name',
        'driver_mobile_no',
        'driver_license',
        'driver_aadhaar_no',
        'driver_address',
        'eway_bill_no',
        'eway_billing_date',
        'gr_no',
        'gr_date',
        'gr_to',
        'mt',
        'mode_of_transport',
        'gate_entry_no',
        'truck_in_time',
        'truck_out_time',
        'time_out_dispatch',
        'toll_kanta_name',
        'toll_receipt_no',
        'distance_km',
        'cartage',
        'cartage_rate_per_ton',
        'loading',
        'unloading',
        'laffa_charges',
        'misc_charges',
        'green_tax',
        'root_permit_no',
        'approx_value_of_goods',
        'sending_state',
        'tax_category',
        'approx_tax_value',
        'use_print_setting',
        'repair_charges',
        'breakage_charges',
        'work_order_no',
        'against_challan_no',
        'loss_charges',
        'dismantling_charges',
        'painting_charges',
        'partial_assembly',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'eway_billing_date' => 'date',
            'gr_date' => 'date',
            'total_quantity' => 'decimal:4',
            'total_weight_actual' => 'decimal:4',
            'total_weight_manual' => 'decimal:4',
            'total_weight_kg' => 'decimal:4',
            'total_rejected_qty' => 'decimal:4',
            'total_breakage_amt' => 'decimal:2',
            'total_repair_amt' => 'decimal:2',
            'cartage' => 'decimal:2',
            'cartage_rate_per_ton' => 'decimal:2',
            'loading' => 'decimal:2',
            'unloading' => 'decimal:2',
            'laffa_charges' => 'decimal:2',
            'misc_charges' => 'decimal:2',
            'green_tax' => 'decimal:2',
            'approx_value_of_goods' => 'decimal:2',
            'approx_tax_value' => 'decimal:2',
            'repair_charges' => 'decimal:2',
            'breakage_charges' => 'decimal:2',
            'loss_charges' => 'decimal:2',
            'dismantling_charges' => 'decimal:2',
            'painting_charges' => 'decimal:2',
            'distance_km' => 'decimal:2',
            'partial_assembly' => 'array',
        ];
    }

    /**
     * Client who returned the materials.
     *
     * @return BelongsTo<clients, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    /**
     * Godown where items were received.
     *
     * @return BelongsTo<Godown, $this>
     */
    public function godownRecord(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    /**
     * User who recorded the receive voucher.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Line items in this receive voucher.
     *
     * @return HasMany<ClientReceiveItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ClientReceiveItem::class, 'client_receive_id');
    }
}
