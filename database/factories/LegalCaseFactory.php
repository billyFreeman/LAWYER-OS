<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class LegalCaseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status'      => fake()->randomElement(['open', 'pending', 'closed']),
            'started_at'  => fake()->dateTimeBetween('-1 year', 'now'),
            'closed_at'   => null,
        ];
    }

    /**
     * State: closed case — stamps a real closed_at date.
     */
    public function closed(): static
    {
        return $this->state(fn () => [
            'status'    => 'closed',
            'closed_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * State: open case.
     */
    public function open(): static
    {
        return $this->state(fn () => [
            'status'    => 'open',
            'closed_at' => null,
        ]);
    }
}
