<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemGodownStock extends Model
{
    protected $table = 'item_godown_stocks';

    protected $fillable = [
        'item_id',
        'godown_id',
        'current_stock',
    ];

    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:4',
        ];
    }

    /**
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * @return BelongsTo<Godown, $this>
     */
    public function godown(): BelongsTo
    {
        return $this->belongsTo(Godown::class);
    }
}
