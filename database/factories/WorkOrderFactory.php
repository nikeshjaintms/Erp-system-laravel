<?php

namespace Database\Factories;

use App\Models\clients;
use App\Models\Godown;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkOrder>
 */
class WorkOrderFactory extends Factory
{
    protected $model = WorkOrder::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = 1500.00;
        $gstRate = 18.00;
        $gstAmt = round($total * ($gstRate / 100), 2);

        return [
            'work_order_no' => 'WO-'.fake()->unique()->numerify('####'),
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'godown_id' => Godown::factory(),
            'client_id' => clients::factory(),
            'client_so_no' => 'SO-'.fake()->numerify('####'),
            'is_tonnage_rate_used' => false,
            'tonnage_rate' => 0,
            'total' => $total,
            'gst_rate' => $gstRate,
            'gst_amount' => $gstAmt,
            'final_total' => $total + $gstAmt,
            'has_validity' => true,
            'validity_from_date' => now()->toDateString(),
            'validity_to_date' => now()->addMonths(3)->toDateString(),
            'site_address' => fake()->streetAddress(),
            'billing_address' => fake()->address(),
            'status' => 'Active',
            'created_by' => User::factory(),
        ];
    }
}
