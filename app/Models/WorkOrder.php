<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use HasFactory;

    protected $table = 'work_orders';

    protected $fillable = [
        'work_order_no',
        'date',
        'godown',
        'godown_id',
        'client_id',
        'client_so_no',
        'is_tonnage_rate_used',
        'tonnage_rate',
        'total',
        'gst_rate',
        'gst_amount',
        'final_total',
        'has_validity',
        'validity_from_date',
        'validity_to_date',
        'site_address',
        'billing_address',
        'is_manual_address',
        'manual_address',
        'description',
        'status',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'validity_from_date' => 'date',
        'validity_to_date' => 'date',
        'is_tonnage_rate_used' => 'boolean',
        'tonnage_rate' => 'decimal:2',
        'total' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'final_total' => 'decimal:2',
        'has_validity' => 'boolean',
        'is_manual_address' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    public function godownModel(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(WorkOrderItem::class, 'work_order_id');
    }

    public function getTotalQuantityAttribute(): float
    {
        return (float) $this->items->sum('quantity');
    }

    public function getTotalItemsCountAttribute(): int
    {
        return $this->items->count();
    }

    public function getTotalCalculatedAttribute(): float
    {
        if ((float) $this->total > 0) {
            return (float) $this->total;
        }

        return (float) $this->items->sum(function (WorkOrderItem $item) {
            return $item->calculated_amount;
        });
    }

    public function getEffectiveGstRateAttribute(): float
    {
        return $this->gst_rate !== null ? (float) $this->gst_rate : 18.00;
    }

    public function getGstRateLabelAttribute(): string
    {
        $formatted = number_format($this->effective_gst_rate, 2, '.', '');

        return rtrim(rtrim($formatted, '0'), '.');
    }

    public function getGstAmountCalculatedAttribute(): float
    {
        if ((float) $this->gst_amount > 0) {
            return (float) $this->gst_amount;
        }

        return round($this->total_calculated * ($this->effective_gst_rate / 100), 2);
    }

    public function getFinalTotalCalculatedAttribute(): float
    {
        if ((float) $this->final_total > 0) {
            return (float) $this->final_total;
        }

        return round($this->total_calculated + $this->gst_amount_calculated, 2);
    }

    public function getEffectiveAddressAttribute(): string
    {
        if ($this->is_manual_address && ! empty($this->manual_address)) {
            return $this->manual_address;
        }

        return $this->site_address ?? $this->billing_address ?? '—';
    }
}
