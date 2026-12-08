<?php

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(ClientFactory::class)]
class clients extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'gst_number',
        'permanent_address',
        'site_address',
    ];

    public function clientIssues(): HasMany
    {
        return $this->hasMany(ClientIssue::class, 'client_id');
    }

    public function clientReceives(): HasMany
    {
        return $this->hasMany(ClientReceive::class, 'client_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'client_id');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'client_id');
    }

    public function billingInvoices(): HasMany
    {
        return $this->hasMany(BillingInvoice::class, 'client_id');
    }

    public function billingNotes(): HasMany
    {
        return $this->hasMany(BillingNote::class, 'client_id');
    }
}
