@extends('layouts.app')

@section('title', 'Create Employee')
@section('page-title', 'Create Employee')
@section('page-subtitle', 'Add a payroll-ready employee profile with salary, deductions, and payout details.')

@section('content')
<form method="POST" action="{{ route('employees.store') }}" class="space-y-6">
    @csrf
    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">Identity</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Full Name</label>
                <input name="name" value="{{ old('name') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Phone</label>
                <input name="phone" value="{{ old('phone') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Temporary Password</label>
                <input type="password" name="password" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
        </div>
    </section>

    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">Work & Salary</h2>
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Department</label>
                <input name="department" value="{{ old('department') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Position</label>
                <input name="position" value="{{ old('position') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Base Salary</label>
                <input type="number" min="0" name="base_salary" value="{{ old('base_salary') }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Housing Allowance</label>
                <input type="number" min="0" name="housing_allowance" value="{{ old('housing_allowance', 0) }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Transport Allowance</label>
                <input type="number" min="0" name="transport_allowance" value="{{ old('transport_allowance', 0) }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Tax Rate (%)</label>
                <input type="number" min="0" max="100" step="0.01" name="tax_rate" value="{{ old('tax_rate', 0) }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Pension Rate (%)</label>
                <input type="number" min="0" max="100" step="0.01" name="pension_rate" value="{{ old('pension_rate', 0) }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
        </div>
    </section>

    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">Payment</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Payment Method</label>
                <select name="payment_method" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
                    <option value="mobile_money" @selected(old('payment_method') === 'mobile_money')>Mobile Money</option>
                    <option value="bank" @selected(old('payment_method') === 'bank')>Bank</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Mobile Money Number</label>
                <input name="mobile_money_number" value="{{ old('mobile_money_number') }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Bank Name</label>
                <input name="bank_name" value="{{ old('bank_name') }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Account Number</label>
                <input name="account_number" value="{{ old('account_number') }}" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('employees.index') }}" class="rounded-md border border-line px-5 py-3 text-center font-semibold text-muted hover:border-gold/60 hover:text-gold">Cancel</a>
        <button class="rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-5 py-3 font-bold text-[#111827] transition hover:-translate-y-0.5">Create Employee</button>
    </div>
</form>
@endsection
