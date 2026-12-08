<?php

namespace Database\Factories;

use App\Models\Godown;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Godown>
 */
class GodownFactory extends Factory
{
    protected $model = Godown::class;

    public function definition(): array
    {
        $counter = fake()->unique()->numberBetween(10, 99);

        return [
            'name' => fake()->company().' Godown',
            'code' => 'GDN-'.$counter,
            'city' => fake()->city(),
            'address' => fake()->address(),
            'incharge_name' => fake()->name(),
            'contact_number' => fake()->numerify('98########'),
            'is_active' => true,
            'notes' => fake()->sentence(),
        ];
    }
}
