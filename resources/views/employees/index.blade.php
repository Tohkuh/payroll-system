@extends('layouts.app')

@section('title', 'Employees')
@section('page-title', 'Employees')
@section('page-subtitle', 'Manage active employee records, payment details, salary components, and payroll rates.')
@section('page-actions')
    <a href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-4 py-3 text-sm font-bold text-[#111827] transition hover:-translate-y-0.5">
        <i data-lucide="user-plus" class="h-4 w-4"></i>
        Add Employee
    </a>
@endsection

@section('content')
<section class="rounded-md border border-line bg-panel">
    <div class="flex flex-col gap-4 border-b border-line px-5 py-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-lg font-semibold text-ink">Employee Directory</h2>
        <form method="GET" action="{{ route('employees.index') }}" class="flex w-full gap-2 md:w-auto">
            <input name="search" value="{{ $search }}" class="min-w-0 flex-1 rounded-md border border-line bg-shell px-3 py-2 text-sm text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30 md:w-80" placeholder="Search employees">
            <button class="rounded-md border border-line px-4 py-2 text-sm font-semibold text-muted hover:border-gold/60 hover:text-gold">Search</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-line text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Employee</th>
                    <th class="px-5 py-3">Department</th>
                    <th class="px-5 py-3 text-right">Base Salary</th>
                    <th class="px-5 py-3">Payment</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($employees as $employee)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $employee->name }}</p>
                            <p class="text-xs text-muted">{{ $employee->employee_id }} · {{ $employee->email }}</p>
                        </td>
                        <td class="px-5 py-4 text-muted">{{ $employee->department }}<br><span class="text-xs">{{ $employee->position }}</span></td>
                        <td class="px-5 py-4 text-right text-ink">{{ number_format($employee->base_salary, 0) }} XAF</td>
                        <td class="px-5 py-4 capitalize text-muted">{{ str_replace('_', ' ', $employee->payment_method) }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $employee->status === 'active' ? 'border-emerald-500/30 bg-emerald-500/15 text-emerald-300' : 'border-zinc-500/30 bg-zinc-500/15 text-zinc-300' }}">{{ $employee->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('employees.show', $employee) }}" class="font-semibold text-gold hover:text-[#ffd56b]">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-muted">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-line px-5 py-4">{{ $employees->links() }}</div>
</section>
@endsection
