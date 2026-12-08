<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingInvoice extends Model
{
    use HasFactory;

    protected $table = 'billing_invoices';

    protected $fillable = [
        'bill_no',
        'date',
        'client_id',
        'from_date',
        'to_date',
        'tax_category',
        'billing_code',
        'sale_account',
        'work_order_no',
        'godown',
        'godown_id',
        'site_address',
        'billing_address',
        'hire_charges_before_discount',
        'is_discount_enabled',
        'discount_amt',
        'discount_percent',
        'total_hire_amt',
        'breakage_charges',
        'loss_charges',
        'repair_charges',
        'cartage',
        'loading',
        'unloading',
        'laffa',
        'miscellaneous',
        'green_tax',
        'dismantling_charges',
        'painting_charges',
        'taxable_amt',
        'tcs_category',
        'tcs_percent',
        'tcs_amt',
        'cgst_enabled',
        'cgst_percent',
        'cgst_amt',
        'sgst_enabled',
        'sgst_percent',
        'sgst_amt',
        'igst_enabled',
        'igst_percent',
        'igst_amt',
        'round_off_enabled',
        'round_off_amt',
        'net_amt',
        'narration',
        'code_away_from_provision',
        'irn',
        'ack_no',
        'ack_date',
        'new_bill_against_old_cancelled',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'from_date' => 'date',
            'to_date' => 'date',
            'ack_date' => 'date',
            'hire_charges_before_discount' => 'decimal:2',
            'is_discount_enabled' => 'boolean',
            'discount_amt' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'total_hire_amt' => 'decimal:2',
            'breakage_charges' => 'decimal:2',
            'loss_charges' => 'decimal:2',
            'repair_charges' => 'decimal:2',
            'cartage' => 'decimal:2',
            'loading' => 'decimal:2',
            'unloading' => 'decimal:2',
            'laffa' => 'decimal:2',
            'miscellaneous' => 'decimal:2',
            'green_tax' => 'decimal:2',
            'dismantling_charges' => 'decimal:2',
            'painting_charges' => 'decimal:2',
            'taxable_amt' => 'decimal:2',
            'tcs_percent' => 'decimal:2',
            'tcs_amt' => 'decimal:2',
            'cgst_enabled' => 'boolean',
            'cgst_percent' => 'decimal:2',
            'cgst_amt' => 'decimal:2',
            'sgst_enabled' => 'boolean',
            'sgst_percent' => 'decimal:2',
            'sgst_amt' => 'decimal:2',
            'igst_enabled' => 'boolean',
            'igst_percent' => 'decimal:2',
            'igst_amt' => 'decimal:2',
            'round_off_enabled' => 'boolean',
            'round_off_amt' => 'decimal:2',
            'net_amt' => 'decimal:2',
        ];
    }

    /**
     * Client who is billed.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    /**
     * Godown where billing/material is originated.
     */
    public function godownModel(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    /**
     * Line items on the invoice.
     */
    public function items(): HasMany
    {
        return $this->hasMany(BillingInvoiceItem::class, 'billing_invoice_id');
    }

    /**
     * Credit and debit notes issued against this invoice.
     *
     * @return HasMany<BillingNote, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(BillingNote::class, 'billing_invoice_id');
    }
}
