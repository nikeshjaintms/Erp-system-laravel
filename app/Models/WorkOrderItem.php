<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderItem extends Model
{
    use HasFactory;

    protected $table = 'work_order_items';

    protected $fillable = [
        'work_order_id',
        'item_id',
        'item_code',
        'item_name',
        'days',
        'quantity',
        'hire_rate',
        'amount',
    ];

    protected $casts = [
        'days' => 'integer',
        'quantity' => 'decimal:2',
        'hire_rate' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function getCalculatedAmountAttribute(): float
    {
        if ((float) $this->amount > 0) {
            return (float) $this->amount;
        }

        $days = (int) ($this->days > 0 ? $this->days : 1);

        return (float) ($this->quantity * $days * $this->hire_rate);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
