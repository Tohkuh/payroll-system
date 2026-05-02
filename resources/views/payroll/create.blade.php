@extends('layouts.app')

@section('title', 'Create Payroll')
@section('page-title', 'Create Payroll Run')
@section('page-subtitle', 'Generate payroll items from all active employees for a selected month and year.')

@section('content')
<form method="POST" action="{{ route('payroll.store') }}" class="max-w-3xl rounded-md border border-line bg-panel p-5">
    @csrf
    <div class="grid gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-ink">Title</label>
            <input name="title" value="{{ old('title') }}" required placeholder="May 2026 Payroll" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-ink">Period Month</label>
            <select name="period_month" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
                @foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                    <option value="{{ $month }}" @selected(old('period_month', now()->format('F')) === $month)>{{ $month }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-ink">Period Year</label>
            <input type="number" name="period_year" value="{{ old('period_year', now()->year) }}" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
        </div>
    </div>
    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('payroll.index') }}" class="rounded-md border border-line px-5 py-3 text-center font-semibold text-muted hover:border-gold/60 hover:text-gold">Cancel</a>
        <button class="rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-5 py-3 font-bold text-[#111827] transition hover:-translate-y-0.5">Generate Payroll</button>
    </div>
</form>
@endsection
