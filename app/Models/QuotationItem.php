<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    use HasFactory;

    protected $table = 'quotation_items';

    protected $fillable = [
        'quotation_id',
        'item_id',
        'item_code',
        'item_name',
        'quantity',
        'rate_rpd',
        'loss_charge',
        'days',
        'rental_amt',
        'security_amt',
        'weight',
        'total_weight',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'rate_rpd' => 'decimal:2',
            'loss_charge' => 'decimal:2',
            'days' => 'integer',
            'rental_amt' => 'decimal:2',
            'security_amt' => 'decimal:2',
            'weight' => 'decimal:2',
            'total_weight' => 'decimal:2',
        ];
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
