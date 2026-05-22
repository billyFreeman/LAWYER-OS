<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\LegalCase;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // ── Resolve or create the two dev tenants ─────────────────
        $tenant1 = Tenant::firstOrCreate(['name' => 'Alpha Law Firm'],  ['subscription_plan' => 'premium']);
        $tenant2 = Tenant::firstOrCreate(['name' => 'Beta Legal Group'], ['subscription_plan' => 'basic']);

        // ── Ensure each tenant has at least one client ────────────
        $client1 = Client::withoutGlobalScopes()->firstOrCreate(
            ['email' => 'client.alpha@example.com', 'tenant_id' => $tenant1->id],
            ['name' => 'Ahmed Benali', 'phone' => '+212600000001', 'tenant_id' => $tenant1->id]
        );
        $client2 = Client::withoutGlobalScopes()->firstOrCreate(
            ['email' => 'client.beta@example.com', 'tenant_id' => $tenant2->id],
            ['name' => 'Sara Ouali', 'phone' => '+212600000002', 'tenant_id' => $tenant2->id]
        );

        $statuses = InvoiceStatus::values();

        // ── 5 invoices for Tenant 1 ───────────────────────────────
        for ($i = 1; $i <= 5; $i++) {
            $status    = $statuses[($i - 1) % count($statuses)];
            $issueDate = now()->subDays(rand(10, 60));
            $dueDate   = $issueDate->copy()->addDays(30);
            $paidAt    = $status === 'paid' ? $issueDate->copy()->addDays(rand(1, 15)) : null;

            $invoice = Invoice::withoutGlobalScopes()->create([
                'tenant_id'    => $tenant1->id,
                'client_id'    => $client1->id,
                'case_id'      => null,
                'number'       => 'INV-SEED-T1-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'status'       => $status,
                'issue_date'   => $issueDate->toDateString(),
                'due_date'     => $dueDate->toDateString(),
                'total_amount' => 0,
                'notes'        => "Seeded invoice #{$i} for Alpha Law Firm.",
                'paid_at'      => $paidAt,
            ]);

            $this->createItems($invoice);
        }

        // ── 5 invoices for Tenant 2 ───────────────────────────────
        for ($i = 1; $i <= 5; $i++) {
            $status    = $statuses[($i) % count($statuses)];
            $issueDate = now()->subDays(rand(5, 90));
            $dueDate   = $issueDate->copy()->addDays(14);
            $paidAt    = $status === 'paid' ? $issueDate->copy()->addDays(rand(1, 10)) : null;

            $invoice = Invoice::withoutGlobalScopes()->create([
                'tenant_id'    => $tenant2->id,
                'client_id'    => $client2->id,
                'case_id'      => null,
                'number'       => 'INV-SEED-T2-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'status'       => $status,
                'issue_date'   => $issueDate->toDateString(),
                'due_date'     => $dueDate->toDateString(),
                'total_amount' => 0,
                'notes'        => "Seeded invoice #{$i} for Beta Legal Group.",
                'paid_at'      => $paidAt,
            ]);

            $this->createItems($invoice);
        }
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    private function createItems(Invoice $invoice): void
    {
        $items = [
            [
                'invoice_id'  => $invoice->id,
                'description' => 'Legal Consultation',
                'quantity'    => rand(1, 3),
                'unit_price'  => 500.00,
                'total'       => 0,
            ],
            [
                'invoice_id'  => $invoice->id,
                'description' => 'Court Representation',
                'quantity'    => 1,
                'unit_price'  => round(rand(1500, 5000) / 100) * 100,
                'total'       => 0,
            ],
        ];

        $total = 0;
        foreach ($items as &$item) {
            $item['total'] = $item['quantity'] * $item['unit_price'];
            $total        += $item['total'];
            InvoiceItem::create($item);
        }

        $invoice->update(['total_amount' => $total]);
    }
}
