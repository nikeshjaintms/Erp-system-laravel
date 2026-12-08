<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingNote extends Model
{
    use HasFactory;

    protected $table = 'billing_notes';

    protected $fillable = [
        'note_no',
        'note_type',
        'date',
        'billing_invoice_id',
        'client_id',
        'godown',
        'godown_id',
        'site_address',
        'billing_address',
        'reason',
        'tax_category',
        'subtotal_amt',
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
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'subtotal_amt' => 'decimal:2',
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
     * Parent billing invoice against which this note is issued.
     *
     * @return BelongsTo<BillingInvoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(BillingInvoice::class, 'billing_invoice_id');
    }

    /**
     * Client associated with the note.
     *
     * @return BelongsTo<clients, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    /**
     * Godown reference.
     *
     * @return BelongsTo<Godown, $this>
     */
    public function godownModel(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    /**
     * User who created this note.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Line items on the credit/debit note.
     *
     * @return HasMany<BillingNoteItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(BillingNoteItem::class, 'billing_note_id');
    }
}
