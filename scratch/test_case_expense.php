<?php

use App\Models\LegalCase;
use App\Models\ExpenseCategory;
use App\Models\User;
use App\Services\CaseExpenseService;
use Illuminate\Support\Facades\Auth;

// Set up context
$user = User::where('role', 'lawyer')->first();
if (!$user) {
    echo "No lawyer user found\n";
    exit;
}
Auth::login($user);

$case = LegalCase::find(3);
if (!$case) {
    echo "Case 3 not found\n";
    exit;
}

$category = ExpenseCategory::where('tenant_id', $user->tenant_id)->first();
if (!$category) {
    echo "No category found for tenant\n";
    exit;
}

$service = app(CaseExpenseService::class);

try {
    $expenseData = [
        'title'          => 'Test Automated Expense',
        'amount'         => 123.45,
        'category_id'    => $category->id,
        'expense_date'   => now()->format('Y-m-d'),
        'payment_method' => 'cash',
        'status'         => \App\Enums\ExpenseStatus::Paid,
    ];

    $allocation = $service->createAndAllocateExpense($expenseData, $case, true);
    echo "Successfully created allocation ID: " . $allocation->id . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
