<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientIssueItem extends Model
{
    use HasFactory;

    protected $table = 'client_issue_items';

    protected $fillable = [
        'client_issue_id',
        'item_id',
        'item_code',
        'item_name',
        'quantity',
        'rate',
        'balance',
        'item_weight',
        'total_weight',
        'work_order_no',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'rate' => 'decimal:4',
            'balance' => 'decimal:4',
            'item_weight' => 'decimal:4',
            'total_weight' => 'decimal:4',
        ];
    }

    /**
     * The parent issue transaction.
     *
     * @return BelongsTo<ClientIssue, $this>
     */
    public function clientIssue(): BelongsTo
    {
        return $this->belongsTo(ClientIssue::class, 'client_issue_id');
    }

    /**
     * The master item.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
