<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use HasFactory;

    protected $table = 'quotations';

    protected $fillable = [
        'quotation_no',
        'date',
        'valid_until',
        'client_id',
        'contractor_name',
        'godown',
        'godown_id',
        'site_address',
        'billing_address',
        'total_rental_amt',
        'total_security_amt',
        'total_weight',
        'gst_rate',
        'gst_amount',
        'grand_total',
        'security_gst_amount',
        'security_grand_total',
        'terms_conditions',
        'remarks',
        'status',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'valid_until' => 'date',
            'total_rental_amt' => 'decimal:2',
            'total_security_amt' => 'decimal:2',
            'total_weight' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'gst_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'security_gst_amount' => 'decimal:2',
            'security_grand_total' => 'decimal:2',
        ];
    }

    /**
     * Standard shuttering quotation terms & conditions matching PDF template.
     *
     * @return array<int, string>
     */
    public static function defaultTermsList(): array
    {
        return [
            'Bill Shall be paid on monthly basis within 10th of the following month. Otherwise, it will attract 18% interest per annum',
            "On non Payment of two bills amount, the firm has the right to take the goods back at customer's cost and risk",
            'The full cost price of unreturned material will be charged along with its hire charges.',
            'The goods at all times remain the sole property of SSS',
            'Transportation from & to godown is to be paid by customer. And the Truck Should Reach our Godown before 4.00 p.m on Working day',
            'An Undated Cheque Equivalent to cost of material will be required as security.',
            'Three Month Rent to be deposited in Our bank account and 3 Undated Cheques of Monthly Rental Amount will be required as advance',
            'Minimum hiring period will be 3 months.',
            'Tax should be charged extra GST @ 18%. (As per Govt. Prescribe rates)',
            'Rental will be charged on actual days basis and rental starts from the date of dispatch of materail from our godown till the date we receive Our material back.',
            'Party should submit Signed P.O on their Letter pad with Quantities of materials required on Rental Basis.',
            'I/We agree to abide by the above terms & Condition.',
            'This Quotation is valid for 30 days',
            'In any Circumstances Contractor may not pay the Due Amount of Bills We the undersigned Builder/Developer/Organizer/Owner will pay the Due and Return your Material as it was supplied. And in case of loss or damage to material supplies by Sumit Shuttering Store, we will pay full',
        ];
    }

    /**
     * Get formatted terms lines for display or PDF rendering.
     *
     * @return array<int, string>
     */
    public function getTermsLinesAttribute(): array
    {
        if (empty(trim((string) $this->terms_conditions))) {
            return self::defaultTermsList();
        }

        $lines = preg_split('/\r\n|\r|\n/', trim((string) $this->terms_conditions)) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(clients::class, 'client_id');
    }

    public function godownModel(): BelongsTo
    {
        return $this->belongsTo(Godown::class, 'godown_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class, 'quotation_id');
    }
}
