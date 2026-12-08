<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientReceiveItem extends Model
{
    use HasFactory;

    protected $table = 'client_receive_items';

    protected $fillable = [
        'client_receive_id',
        'item_id',
        'item_code',
        'item_name',
        'against_assembly',
        'quantity',
        'rate',
        'balance',
        'item_weight',
        'total_weight',
        'rejected_qty',
        'breakage_qty',
        'breakage_rate',
        'breakage_amt',
        'breakage_desc',
        'repair_qty',
        'repair_rate',
        'repair_amt',
        'repair_desc',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'rate' => 'decimal:4',
            'balance' => 'decimal:4',
            'item_weight' => 'decimal:4',
            'total_weight' => 'decimal:4',
            'rejected_qty' => 'decimal:4',
            'breakage_qty' => 'decimal:4',
            'breakage_rate' => 'decimal:4',
            'breakage_amt' => 'decimal:2',
            'repair_qty' => 'decimal:4',
            'repair_rate' => 'decimal:4',
            'repair_amt' => 'decimal:2',
        ];
    }

    /**
     * Parent receive transaction.
     *
     * @return BelongsTo<ClientReceive, $this>
     */
    public function clientReceive(): BelongsTo
    {
        return $this->belongsTo(ClientReceive::class, 'client_receive_id');
    }

    /**
     * Master inventory item.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
