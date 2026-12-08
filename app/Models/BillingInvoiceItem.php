<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingInvoiceItem extends Model
{
    use HasFactory;

    protected $table = 'billing_invoice_items';

    protected $fillable = [
        'billing_invoice_id',
        'item_id',
        'item_code',
        'item_name',
        'item_group',
        'from_date',
        'to_date',
        'quantity',
        'days',
        'days_qty',
        'rate',
        'amt',
        'dis_percent',
        'dis_amt',
        'amt_after_dis',
        'total_amt',
    ];

    protected function casts(): array
    {
        return [
            'from_date' => 'date',
            'to_date' => 'date',
            'quantity' => 'decimal:2',
            'days' => 'integer',
            'days_qty' => 'decimal:2',
            'rate' => 'decimal:2',
            'amt' => 'decimal:2',
            'dis_percent' => 'decimal:2',
            'dis_amt' => 'decimal:2',
            'amt_after_dis' => 'decimal:2',
            'total_amt' => 'decimal:2',
        ];
    }

    /**
     * Parent invoice.
     */
    public function billingInvoice(): BelongsTo
    {
        return $this->belongsTo(BillingInvoice::class, 'billing_invoice_id');
    }

    /**
     * Catalog item reference.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
