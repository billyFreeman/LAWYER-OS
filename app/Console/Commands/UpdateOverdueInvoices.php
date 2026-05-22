<?php

namespace App\Console\Commands;

use App\Services\CaseBillingService;
use Illuminate\Console\Command;

class UpdateOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'billing:update-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan and update the status of overdue case billings';

    /**
     * Execute the console command.
     */
    public function handle(CaseBillingService $service)
    {
        $this->info('Scanning for overdue invoices...');
        
        $count = $service->processOverdueInvoices();
        
        $this->info("Successfully updated {$count} invoices to overdue status.");
        
        return Command::SUCCESS;
    }
}
