<?php

namespace Database\Factories;

use App\Models\BillingInvoice;
use App\Models\clients;
use App\Models\Godown;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BillingInvoice>
 */
class BillingInvoiceFactory extends Factory
{
    protected $model = BillingInvoice::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bill_no' => 'SSHB'.fake()->unique()->numerify('#####'),
            'date' => now()->toDateString(),
            'client_id' => clients::factory(),
            'from_date' => now()->startOfMonth()->toDateString(),
            'to_date' => now()->endOfMonth()->toDateString(),
            'tax_category' => 'GST 18%',
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'site_address' => fake()->streetAddress(),
            'billing_address' => fake()->address(),
            'hire_charges_before_discount' => 1000.00,
            'total_hire_amt' => 1000.00,
            'taxable_amt' => 1000.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9.00,
            'cgst_amt' => 90.00,
            'sgst_enabled' => true,
            'sgst_percent' => 9.00,
            'sgst_amt' => 90.00,
            'igst_enabled' => false,
            'igst_percent' => 0.00,
            'igst_amt' => 0.00,
            'round_off_enabled' => false,
            'round_off_amt' => 0.00,
            'net_amt' => 1180.00,
            'status' => 'Active',
        ];
    }
}
