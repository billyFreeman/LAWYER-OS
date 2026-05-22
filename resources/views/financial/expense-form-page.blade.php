@extends('layouts.app')

@section('content')
<livewire:expenses.expense-form :expenseId="$expenseId ?? null" />
@endsection
