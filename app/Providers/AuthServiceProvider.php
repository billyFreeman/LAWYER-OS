<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\LegalCase;
use App\Policies\ClientPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\LegalCasePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Client::class                    => ClientPolicy::class,
        LegalCase::class                 => LegalCasePolicy::class,
        \App\Models\Task::class          => \App\Policies\TaskPolicy::class,
        Invoice::class                   => InvoicePolicy::class,
        \App\Models\Expense::class          => \App\Policies\ExpensePolicy::class,
        \App\Models\ExpenseCategory::class  => \App\Policies\ExpenseCategoryPolicy::class,
        \App\Models\CaseExpense::class      => \App\Policies\CaseExpensePolicy::class,
        \App\Models\Hearing::class          => \App\Policies\HearingPolicy::class,
        \App\Models\CaseBilling::class      => \App\Policies\CaseBillingPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
    
}

