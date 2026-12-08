<?php

namespace Database\Factories;

use App\Models\ClientIssue;
use App\Models\clients;
use App\Models\Godown;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientIssue>
 */
class ClientIssueFactory extends Factory
{
    protected $model = ClientIssue::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'issue_no' => 'SHI'.fake()->unique()->numerify('#####'),
            'date' => now()->toDateString(),
            'client_id' => clients::factory(),
            'billing_code' => 'BILL-'.fake()->numerify('###'),
            'client_ref_no' => 'REF-'.fake()->numerify('###'),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'site_address' => fake()->streetAddress(),
            'billing_address' => fake()->address(),
            'total_weight_manual' => 100.00,
            'total_weight_actual' => 100.00,
            'total_quantity' => 10.00,
            'status' => 'Dispatched',
            'vehicle_number' => 'GJ-01-AB-'.fake()->numerify('####'),
            'transporter_name' => 'National Logistics',
            'approx_taxable_amt' => 1000.00,
            'cgst_rate' => 9.00,
            'cgst_amount' => 90.00,
            'sgst_rate' => 9.00,
            'sgst_amount' => 90.00,
            'igst_rate' => 0.00,
            'igst_amount' => 0.00,
            'net_amount' => 1180.00,
            'created_by' => User::factory(),
        ];
    }
}
