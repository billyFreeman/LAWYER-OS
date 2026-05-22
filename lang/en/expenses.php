<?php

return [

    // ── Index page ──────────────────────────────────────
    'index' => [
        'title'       => 'Expenses',
        'subtitle'    => 'Track and manage firm operational expenses.',
        'add_expense' => 'Add Expense',
        'empty'       => 'No expenses found',
        'empty_sub'   => 'Add your first expense to start tracking firm costs.',
    ],

    // ── Summary cards ────────────────────────────────────
    'summary' => [
        'total'   => 'Total Expenses',
        'entries' => 'entries',
    ],

    // ── Status labels ────────────────────────────────────
    'status' => [
        'paid'        => 'Paid',
        'pending'     => 'Pending',
        'reimbursed'  => 'Reimbursed',
    ],

    // ── Payment methods ──────────────────────────────────
    'payment_method' => [
        'cash'          => 'Cash',
        'bank_transfer' => 'Bank Transfer',
        'cheque'        => 'Cheque',
        'credit_card'   => 'Credit Card',
        'other'         => 'Other',
    ],

    // ── Filters ──────────────────────────────────────────
    'filters' => [
        'search'         => 'Search title or vendor…',
        'all_statuses'   => 'All Statuses',
        'all_categories' => 'All Categories',
        'date_from'      => 'From date',
        'date_to'        => 'To date',
        'reset'          => 'Reset filters',
    ],

    // ── Table headers ─────────────────────────────────────
    'table' => [
        'title'        => 'Title',
        'category'     => 'Category',
        'amount'       => 'Amount',
        'date'         => 'Date',
        'status'       => 'Status',
        'receipt'      => 'Receipt',
        'view_receipt' => 'View',
    ],

    // ── Form ─────────────────────────────────────────────
    'form' => [
        'create_title'        => 'New Expense',
        'edit_title'          => 'Edit Expense',
        'title'               => 'Title',
        'title_placeholder'   => 'e.g. Office Rent — May 2026',
        'amount'              => 'Amount',
        'expense_date'        => 'Expense Date',
        'category'            => 'Category',
        'no_category'         => 'No Category',
        'payment_method'      => 'Payment Method',
        'no_method'           => 'Select method…',
        'vendor_name'         => 'Vendor / Supplier',
        'vendor_placeholder'  => 'e.g. LYDEC, Maroc Telecom…',
        'status'              => 'Status',
        'description'         => 'Notes',
        'description_placeholder' => 'Optional internal notes…',
        'tax_deductible'      => 'Tax Deductible',
        'tax_deductible_hint' => 'Mark this expense as eligible for tax deduction.',
        'receipt'             => 'Receipt / Invoice',
        'receipt_hint'        => 'Click to upload a receipt',
        'existing_receipt'    => 'Existing receipt attached',
        'remove_receipt'      => 'Remove',
        'save'                => 'Save Expense',
        'cancel'              => 'Cancel',
    ],

    // ── Delete modal ─────────────────────────────────────
    'delete' => [
        'confirm_title' => 'Delete Expense?',
        'confirm_body'  => 'This action will soft-delete the expense. It can be recovered by an administrator.',
        'confirm'       => 'Delete',
        'cancel'        => 'Cancel',
    ],

    // ── Flash messages ───────────────────────────────────
    'flash' => [
        'created' => 'Expense created successfully.',
        'updated' => 'Expense updated successfully.',
        'deleted' => 'Expense deleted.',
    ],

    // ── Validation ───────────────────────────────────────
    'validation' => [
        'amount_min'  => 'The amount must be greater than zero.',
        'date_future' => 'The expense date cannot be in the future.',
        'receipt_size'=> 'The receipt file must not exceed 5MB.',
        'receipt_type'=> 'Accepted file types: JPG, PNG, PDF, WEBP.',
    ],

    // ── Receipt ──────────────────────────────────────────
    'receipt' => [
        'not_found'   => 'This expense has no receipt attached.',
        'file_missing'=> 'Receipt file not found on storage.',
    ],

    // ── Analytics dashboard ───────────────────────────────
    'analytics' => [
        'title'           => 'Financial Reports',
        'subtitle'        => 'Profit & Loss analysis, cash flow, and expense breakdown.',
        'full_year'       => 'Full Year',
        'revenue'         => 'Revenue',
        'total_expenses'  => 'Total Expenses',
        'net_profit'      => 'Net Profit',
        'margin'          => 'margin',
        'cashflow'        => 'Cash Flow',
        'paid_only'       => 'paid expenses only',
        'monthly_trend'   => 'Monthly Revenue vs Expenses',
        'by_category'     => 'Expenses by Category',
        'no_data'         => 'No data for this period.',
        'entries'         => 'entries',
        'tax_deductible'  => 'Tax Deductible Expenses',
        'tax_deductible_hint' => 'Total of expenses marked as tax deductible for this period.',
        'cash_inflow'     => 'Cash Inflow',
        'cash_outflow'    => 'Cash Outflow (paid)',
        'upgrade_title'   => 'Analytics — Professional Feature',
        'upgrade_body'    => 'The financial analytics dashboard is available on the Professional and Enterprise plans. Upgrade to unlock profit & loss analysis, cash flow monitoring, and expense reports.',
        'upgrade_cta'     => 'Upgrade Plan',
        'total_costs'     => 'Total Costs',
        'net_margin'      => 'Net Margin',
        'recoverable'     => 'Recoverable',
        'allocations'     => 'Allocations',
    ],

    // ── Matter Accounting ─────────────────────────────────
    'allocated_success'         => 'Expense allocated to matter successfully.',
    'created_allocated_success' => 'Matter expense created and allocated.',
    'allocation_deleted'        => 'Allocation removed from matter.',
    'analytics_paid_only'       => 'Paid Invoices Only',
];
