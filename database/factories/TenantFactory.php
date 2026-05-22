<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'name'              => $this->faker->company() . ' Law Firm',
            'city'              => $this->faker->city(),
            'subscription_plan' => $this->faker->randomElement(['free', 'basic', 'premium']),
            'bar_number'        => $this->faker->unique()->numerify('BAR-######'),
            'status'            => 'approved',
            'verified_at'       => now(),
        ];
    }
}
