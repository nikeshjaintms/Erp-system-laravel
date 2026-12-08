<?php

namespace Database\Factories;

use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientReceive>
 */
class ClientReceiveFactory extends Factory
{
    protected $model = ClientReceive::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'receive_no' => 'REC-'.fake()->unique()->numerify('#####'),
            'date' => now()->toDateString(),
            'client_id' => clients::factory(),
            'billing_code' => 'BILL-'.fake()->numerify('###'),
            'client_ref_no' => 'REF-'.fake()->numerify('###'),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'site_address' => fake()->streetAddress(),
            'billing_address' => fake()->address(),
            'total_quantity' => 10.00,
            'total_weight_actual' => 100.00,
            'total_weight_manual' => 100.00,
            'total_rejected_qty' => 0.00,
            'total_breakage_amt' => 0.00,
            'total_repair_amt' => 0.00,
            'status' => 'Received',
            'vehicle_number' => 'GJ-01-XY-'.fake()->numerify('####'),
            'transporter_name' => 'Express Roadlines',
            'created_by' => User::factory(),
        ];
    }
}
