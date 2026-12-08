<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Godown extends Model
{
    use HasFactory;

    protected $table = 'godowns';

    protected $fillable = [
        'name',
        'code',
        'city',
        'address',
        'incharge_name',
        'contact_number',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Client issues dispatched from this godown.
     */
    public function clientIssues(): HasMany
    {
        return $this->hasMany(ClientIssue::class, 'godown_id');
    }

    public function clientReceives(): HasMany
    {
        return $this->hasMany(ClientReceive::class, 'godown_id');
    }

    public function billingInvoices(): HasMany
    {
        return $this->hasMany(BillingInvoice::class, 'godown_id');
    }

    public function billingNotes(): HasMany
    {
        return $this->hasMany(BillingNote::class, 'godown_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'godown_id');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'godown_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'godown_id');
    }

    public function itemStocks(): HasMany
    {
        return $this->hasMany(ItemGodownStock::class, 'godown_id');
    }
}
