<?php

namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'              => $this->faker->company(),
            'price'             => $this->faker->randomFloat(2, 1, 50),
            'billing_period'    => $this->faker->randomElement(['weekly', 'monthly', 'yearly']),
            'next_billing_date' => $this->faker->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'status'            => 'active',
            'note'              => null,
        ];
    }
}
