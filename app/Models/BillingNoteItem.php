<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingNoteItem extends Model
{
    use HasFactory;

    protected $table = 'billing_note_items';

    protected $fillable = [
        'billing_note_id',
        'item_id',
        'item_code',
        'item_name',
        'sac_no',
        'quantity',
        'days',
        'rate',
        'amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'days' => 'integer',
            'rate' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Parent credit or debit note.
     *
     * @return BelongsTo<BillingNote, $this>
     */
    public function note(): BelongsTo
    {
        return $this->belongsTo(BillingNote::class, 'billing_note_id');
    }

    /**
     * Master item reference.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
