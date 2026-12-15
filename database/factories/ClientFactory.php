<?php

namespace Database\Factories;

use App\Models\clients;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<clients>
 */
class ClientFactory extends Factory
{
    protected $model = clients::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_code' => 'CL-'.fake()->unique()->numerify('#####'),
            'name' => fake()->company(),
            'phone' => fake()->numerify('9#########'),
            'email' => fake()->unique()->safeEmail(),
            'gst_number' => '24'.strtoupper(fake()->lexify('?????').fake()->numerify('####').fake()->lexify('?')).'1Z'.fake()->numberBetween(1, 9),
            'permanent_address' => fake()->address(),
            'site_address' => fake()->streetAddress().', '.fake()->city(),
        ];
    }
}
