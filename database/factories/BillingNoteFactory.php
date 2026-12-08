<?php

namespace Database\Factories;

use App\Models\BillingInvoice;
use App\Models\BillingNote;
use App\Models\clients;
use App\Models\Godown;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BillingNote>
 */
class BillingNoteFactory extends Factory
{
    protected $model = BillingNote::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'note_no' => 'CN-'.fake()->unique()->numerify('#####'),
            'note_type' => 'Credit Note',
            'date' => now()->toDateString(),
            'billing_invoice_id' => BillingInvoice::factory(),
            'client_id' => clients::factory(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'reason' => 'Rate Difference',
            'tax_category' => 'GST 18%',
            'subtotal_amt' => 100.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9.00,
            'cgst_amt' => 9.00,
            'sgst_enabled' => true,
            'sgst_percent' => 9.00,
            'sgst_amt' => 9.00,
            'igst_enabled' => false,
            'igst_percent' => 0.00,
            'igst_amt' => 0.00,
            'round_off_enabled' => false,
            'round_off_amt' => 0.00,
            'net_amt' => 118.00,
            'status' => 'Active',
            'created_by' => User::factory(),
        ];
    }
}
