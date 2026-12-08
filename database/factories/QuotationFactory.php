<?php

namespace Database\Factories;

use App\Models\clients;
use App\Models\Godown;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quotation>
 */
class QuotationFactory extends Factory
{
    protected $model = Quotation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rental = 1000.00;
        $gstRate = 18.00;
        $gstAmt = round($rental * ($gstRate / 100), 2);

        return [
            'quotation_no' => 'QT-'.fake()->unique()->numerify('#####'),
            'date' => now()->toDateString(),
            'valid_until' => now()->addDays(30)->toDateString(),
            'client_id' => clients::factory(),
            'contractor_name' => fake()->company(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'site_address' => fake()->streetAddress(),
            'billing_address' => fake()->address(),
            'total_rental_amt' => $rental,
            'total_security_amt' => 500.00,
            'total_weight' => 100.00,
            'gst_rate' => $gstRate,
            'gst_amount' => $gstAmt,
            'grand_total' => $rental + $gstAmt,
            'security_gst_amount' => 90.00,
            'security_grand_total' => 590.00,
            'terms_conditions' => implode("\n", Quotation::defaultTermsList()),
            'status' => 'Pending',
            'created_by' => User::factory(),
        ];
    }
}
