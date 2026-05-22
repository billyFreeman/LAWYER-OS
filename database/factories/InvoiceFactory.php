<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'tenant_id'    => Tenant::factory(),
            'client_id'    => Client::factory(),
            'number'       => 'INV-' . $this->faker->unique()->numberBetween(1000, 9999),
            'status'       => InvoiceStatus::Draft,
            'issue_date'   => now()->toDateString(),
            'due_date'     => now()->addDays(30)->toDateString(),
            'total_amount' => 0,
            'notes'        => $this->faker->sentence(),
        ];
    }

    public function sent(): self
    {
        return $this->state(fn () => ['status' => InvoiceStatus::Sent]);
    }

    public function paid(): self
    {
        return $this->state(fn () => [
            'status'  => InvoiceStatus::Paid,
            'paid_at' => now(),
        ]);
    }
}
